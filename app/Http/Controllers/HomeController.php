<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Galeri;
use App\Models\ProgramKerja;
use Carbon\CarbonInterface;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        // Program kerja publik: hanya yang berstatus terlaksana DAN ditandai tampil_publik.
        $proker = ProgramKerja::query()
            ->tampilPublik()
            ->orderByDesc('tanggal_mulai')
            ->limit(6)
            ->get()
            ->map(fn (ProgramKerja $p): array => [
                'nama' => $p->nama,
                'tanggal' => $this->formatTanggal($p->tanggal_mulai, $p->tanggal_selesai),
                'divisi' => ProgramKerja::JENIS_KEGIATAN[$p->jenis_kegiatan] ?? $p->jenis_kegiatan,
                'deskripsi' => $p->deskripsi ?? '',
                'status' => ProgramKerja::STATUS[$p->status] ?? $p->status,
                'publik' => true,
            ])
            ->all();

        $agenda = ProgramKerja::query()
            ->where('tampil_publik', true)
            ->whereIn('status', ['direncanakan', 'berjalan'])
            ->orderBy('tanggal_mulai')
            ->limit(6)
            ->get()
            ->map(fn (ProgramKerja $p): array => [
                'nama' => $p->nama,
                'tanggal' => $this->formatTanggal($p->tanggal_mulai, $p->tanggal_selesai).' • '.(ProgramKerja::JENIS_KEGIATAN[$p->jenis_kegiatan] ?? $p->jenis_kegiatan),
                'jenis' => ProgramKerja::JENIS_KEGIATAN[$p->jenis_kegiatan] ?? $p->jenis_kegiatan,
                'deskripsi' => $p->deskripsi ?? '',
            ])
            ->all();

        // Berita publik: hanya yang berstatus terbit.
        $berita = Berita::query()
            ->terbit()
            ->orderByDesc('tanggal_terbit')
            ->limit(6)
            ->get()
            ->map(fn (Berita $b): array => [
                'judul' => $b->judul,
                'tanggal' => $b->tanggal_terbit->copy()->locale('id')->translatedFormat('j M Y'),
                'ringkasan' => $b->ringkasan,
                'isi' => $this->paragraf($b->isi) ?: [$b->ringkasan],
                'foto' => $b->foto ? asset('storage/'.$b->foto) : null,
                'link' => $b->link_instagram,
            ])
            ->all();

        // Galeri publik: hanya yang berstatus terbit. Klik kotak = buka Instagram.
        $galeri = Galeri::query()
            ->terbit()
            ->orderByDesc('tanggal')
            ->limit(12)
            ->get()
            ->map(fn (Galeri $g): array => [
                'judul' => $g->judul,
                'tanggal' => $g->tanggal->copy()->locale('id')->translatedFormat('j M Y'),
                'foto' => asset('storage/'.$g->foto),
                'link' => $g->link_instagram,
            ])
            ->all();

        return view('home', [
            'data' => [
                'struktur' => [
                    ['nama' => 'Nama Ketua (contoh)', 'jabatan' => 'Ketua Umum', 'divisi' => 'Inti'],
                    ['nama' => 'Nama Wakil (contoh)', 'jabatan' => 'Wakil Ketua', 'divisi' => 'Inti'],
                    ['nama' => 'Nama Sekretaris (contoh)', 'jabatan' => 'Sekretaris', 'divisi' => 'Sekretariat'],
                    ['nama' => 'Nama Bendahara (contoh)', 'jabatan' => 'Bendahara', 'divisi' => 'Keuangan'],
                    ['nama' => 'Nama Kadiv (contoh)', 'jabatan' => 'Kepala Divisi', 'divisi' => 'Pengembangan Diri'],
                    ['nama' => 'Nama Kadiv (contoh)', 'jabatan' => 'Kepala Divisi', 'divisi' => 'Humas & Media'],
                ],
                'proker' => $proker,
                'agenda' => $agenda,
                'berita' => $berita,
                'galeri' => $galeri,
                'prestasi' => [
                    ['judul' => 'Prestasi 1 (contoh)', 'tahun' => '2026', 'keterangan' => 'Keterangan singkat prestasi.'],
                    ['judul' => 'Prestasi 2 (contoh)', 'tahun' => '2026', 'keterangan' => 'Keterangan singkat prestasi.'],
                ],
                'rekrutmen' => [
                    'dibuka' => false,
                    'periodeBerikutnya' => 'Akan diumumkan (contoh)',
                    'persyaratan' => ['Mahasiswa aktif Sistem Informasi (contoh)', 'Persyaratan lain (contoh)'],
                    'jadwal' => ['Pendaftaran: tanggal (contoh)', 'Seleksi: tanggal (contoh)'],
                    'tataCara' => ['Isi formulir pendaftaran (contoh)', 'Ikuti tahapan seleksi (contoh)'],
                ],
            ],
        ]);
    }

    /**
     * Memecah isi berita menjadi daftar paragraf (dipisah baris kosong).
     *
     * @return array<int, string>
     */
    private function paragraf(?string $isi): array
    {
        if ($isi === null || trim($isi) === '') {
            return [];
        }

        return array_values(array_filter(
            array_map('trim', preg_split('/\R{2,}/', trim($isi))),
            fn (string $p): bool => $p !== ''
        ));
    }

    /**
     * Membentuk teks tanggal kegiatan, contoh: "10 Des 2026" atau "10 – 12 Des 2026".
     */
    private function formatTanggal(CarbonInterface $mulai, CarbonInterface $selesai): string
    {
        $mulai = $mulai->copy()->locale('id');
        $selesai = $selesai->copy()->locale('id');

        if ($mulai->isSameDay($selesai)) {
            return $mulai->translatedFormat('j M Y');
        }

        if ($mulai->isSameMonth($selesai, true)) {
            return $mulai->translatedFormat('j').' – '.$selesai->translatedFormat('j M Y');
        }

        return $mulai->translatedFormat('j M Y').' – '.$selesai->translatedFormat('j M Y');
    }
}
