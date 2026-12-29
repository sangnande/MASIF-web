<?php

namespace App\Filament\Resources\Anggarans\Pages;

use App\Filament\Resources\Anggarans\AnggaranResource;
use App\Filament\Widgets\AnggaranSummaryWidget;
use App\Models\Anggaran;
use Filament\Actions\CreateAction;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Url;

class ListAnggarans extends ListRecords
{
    protected static string $resource = AnggaranResource::class;

    #[Url(as: 'tahun')]
    public ?string $tahunAnggaran = null;

    public function mount(): void
    {
        parent::mount();
        $this->tahunAnggaran = $this->tahunAnggaran ?: null;
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
            Action::make('filterTahunAnggaran')
                ->label('Filter Tahun')
                ->icon('heroicon-o-calendar')
                ->form([
                    Select::make('tahun_anggaran')
                        ->label('Tahun Anggaran')
                        ->placeholder('Semua Tahun')
                        ->options(fn (): array => Anggaran::query()
                            ->whereNotNull('tahun_anggaran')
                            ->distinct()
                            ->orderByDesc('tahun_anggaran')
                            ->pluck('tahun_anggaran', 'tahun_anggaran')
                            ->mapWithKeys(fn ($year) => [(string) $year => (string) $year])
                            ->all())
                        ->default($this->tahunAnggaran),
                ])
                ->action(function (array $data): void {
                    $tahun = $data['tahun_anggaran'] ?? null;
                    $this->tahunAnggaran = $tahun ?: null;
                }),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            AnggaranSummaryWidget::class,
        ];
    }

    protected function getTableQuery(): Builder
    {
        $query = parent::getTableQuery();

        return $this->tahunAnggaran === null || $this->tahunAnggaran === ''
            ? $query
            : $query->where('tahun_anggaran', (int) $this->tahunAnggaran);
    }

    public function getWidgetData(): array
    {
        return ['tahunAnggaran' => $this->tahunAnggaran];
    }
}
