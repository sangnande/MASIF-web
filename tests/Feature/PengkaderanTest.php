<?php

namespace Tests\Feature;

use App\Filament\Pages\{RankingPoin, RekapAbsensi};
use App\Filament\Resources\AturanPoinResource\Pages\ManageAturanPoin;
use App\Filament\Resources\PoinResource\Pages\ManagePoin;
use App\Filament\Resources\SesiAbsensiResource\Pages\ManageSesiAbsensi;
use App\Models\{Anggota, AturanPoin, Periode, Poin, SesiAbsensi, User};
use Database\Seeders\{DatabaseSeeder, PengkaderanDemoSeeder};
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PengkaderanTest extends TestCase
{
    use RefreshDatabase;

    private const URL = ['sesi-absensis', 'aturan-poins', 'poins', 'rekap-absensi', 'ranking-poin'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([DatabaseSeeder::class, PengkaderanDemoSeeder::class]);
    }

    public function test_alur_admin_pengkaderan(): void
    {
        $this->actingAs(User::firstWhere('email', 'pengkaderan@demo.test'));
        [$andi, $bela] = Anggota::orderBy('nama')->get()->all();

        Livewire::test(ManageSesiAbsensi::class)
            ->callAction('create', ['nama_sesi' => 'Rapat', 'jenis_kegiatan' => 'rapat_rutin', 'tanggal' => now()->toDateString()])
            ->assertHasNoFormErrors();
        $sesi = SesiAbsensi::firstOrFail();
        $isi = fn (array $hadir) => Livewire::test(ManageSesiAbsensi::class)
            ->callAction(TestAction::make('kehadiran')->table($sesi->fresh()), ['hadir' => $hadir])
            ->assertHasNoFormErrors();

        $isi([$andi->id_anggota, $bela->id_anggota]);
        $this->assertSame('final', $sesi->fresh()->status);
        $this->assertSame(20, (int) Poin::sum('jumlah_poin'));
        $isi([$andi->id_anggota]);
        $this->assertSame(10, (int) Poin::sum('jumlah_poin'));

        Livewire::test(ManageAturanPoin::class)->callAction('create', [
            'nama_aturan' => 'Panitia', 'id_periode' => Periode::value('id_periode'), 'jenis_poin' => 'tambahan',
            'jenis_kegiatan' => 'rapat_rutin', 'jenis_penerima' => 'panitia', 'nilai_poin' => 5, 'status' => 'aktif',
        ])->assertHasNoFormErrors();
        Livewire::test(ManagePoin::class)->callAction('create', [
            'id_sesi' => $sesi->id_sesi, 'id_anggota' => $andi->id_anggota,
            'id_aturan_poin' => AturanPoin::where('nama_aturan', 'Panitia')->value('id_aturan_poin'), 'keterangan' => 'Panitia',
        ])->assertHasNoFormErrors();
        $this->assertSame(15, (int) $andi->poins()->sum('jumlah_poin'));

        foreach ([RekapAbsensi::class, RankingPoin::class] as $page) {
            Livewire::test($page)->assertSee('Andi')->filterTable('periode', Periode::value('id_periode'))->assertSee('Bela');
        }
        foreach (self::URL as $url) {
            $this->get("/admin/$url")->assertOk();
        }
    }

    public function test_anggota_ditolak(): void
    {
        $this->actingAs(User::firstWhere('email', 'andi@demo.test'));
        foreach (self::URL as $url) {
            $this->get("/admin/$url")->assertForbidden();
        }
    }
}
