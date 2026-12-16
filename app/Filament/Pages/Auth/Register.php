<?php

namespace App\Filament\Pages\Auth;

use App\Filament\Auth\Responses\PendingRegistrationResponse;
use App\Models\Role;
use App\Models\User;
use App\Services\RoleAssignmentService;
use DanHarrin\LivewireRateLimiting\Exceptions\TooManyRequestsException;
use Filament\Actions\Action;
use Filament\Auth\Events\Registered;
use Filament\Auth\Http\Responses\Contracts\RegistrationResponse;
use Filament\Auth\Pages\Register as BaseRegister;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use SensitiveParameter;

class Register extends BaseRegister
{
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make([
                    'default' => 1,
                    'sm' => 2,
                ])->schema([
                    TextInput::make('name')
                        ->label('Nama lengkap')
                        ->placeholder('Nama lengkap')
                        ->required()
                        ->maxLength(255)
                        ->autofocus(),
                    TextInput::make('username')
                        ->label('Username')
                        ->placeholder('username')
                        ->maxLength(255)
                        ->unique($this->getUserModel()),
                    TextInput::make('nim')
                        ->label('NIM')
                        ->placeholder('NIM')
                        ->required()
                        ->maxLength(30)
                        ->unique($this->getUserModel(), 'nim'),
                    TextInput::make('email')
                        ->label('Email')
                        ->placeholder('nama@email.com')
                        ->email()
                        ->notRegex('/[<>]/')
                        ->required()
                        ->maxLength(255)
                        ->unique($this->getUserModel()),
                    TextInput::make('angkatan')
                        ->label('Angkatan')
                        ->placeholder('2024')
                        ->numeric()
                        ->required()
                        ->rules(['digits:4']),
                    $this->getPasswordFormComponent()
                        ->placeholder('••••••••'),
                    $this->getPasswordConfirmationFormComponent()
                        ->placeholder('••••••••'),
                    Placeholder::make('registration_notice')
                        ->hiddenLabel()
                        ->content(new HtmlString(
                            '<div class="masif-registration-notice">Setelah dikirim, status akun: Menunggu verifikasi.</div>'
                        ))
                        ->columnSpanFull(),
                ]),
            ])
            ->statePath('data');
    }

    public function getHeading(): string|Htmlable|null
    {
        return 'Daftar Akun';
    }

    public function getTitle(): string|Htmlable
    {
        return 'Daftar Akun';
    }

    public function getSubheading(): string|Htmlable|null
    {
        return 'Akun aktif setelah diverifikasi Super Admin';
    }

    public function getRegisterFormAction(): Action
    {
        return parent::getRegisterFormAction()
            ->label('Kirim Pendaftaran');
    }

    public function getView(): string
    {
        return 'filament.auth.register';
    }

    public function register(): ?RegistrationResponse
    {
        try {
            $this->rateLimit(2);
        } catch (TooManyRequestsException $exception) {
            $this->getRateLimitedNotification($exception)?->send();

            return null;
        }

        if ($this->isRegisterRateLimited($this->data['email'] ?? '')) {
            return null;
        }

        $user = $this->wrapInDatabaseTransaction(function (): Model {
            $this->callHook('beforeValidate');

            $data = $this->form->getState();

            $this->callHook('afterValidate');

            $data = $this->mutateFormDataBeforeRegister($data);

            $this->callHook('beforeRegister');

            $user = $this->handleRegistration($data);

            app(RoleAssignmentService::class)->assign(
                $user,
                Role::query()->where('nama_role', 'Anggota')->firstOrFail(),
            );

            $this->form->model($user)->saveRelationships();

            $this->callHook('afterRegister');

            return $user;
        });

        event(new Registered($user));

        $this->sendEmailVerificationNotification($user);

        Notification::make()
            ->title('Pendaftaran berhasil dikirim')
            ->body('Akun Anda dapat digunakan setelah disetujui Super Admin.')
            ->success()
            ->send();

        return app(PendingRegistrationResponse::class);
    }

    protected function mutateFormDataBeforeRegister(#[SensitiveParameter] array $data): array
    {
        $data['status'] = 'pending';
        $data['status_akun'] = 'pending';
        $username = $data['username'] ?: str((string) $data['email'])->before('@')->toString();
        if (User::query()->where('username', $username)->exists()) {
            $username .= '-'.Str::lower(Str::random(6));
        }
        $data['username'] = $username;

        return $data;
    }
}
