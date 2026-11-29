<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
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
                'proker' => [
                    ['nama' => 'Program Kerja 1 (contoh)', 'tanggal' => 'Januari 2026', 'divisi' => 'Pengembangan Diri', 'deskripsi' => 'Deskripsi singkat kegiatan yang sudah terlaksana.', 'status' => 'Terlaksana', 'publik' => true],
                    ['nama' => 'Program Kerja 2 (contoh)', 'tanggal' => 'Maret 2026', 'divisi' => 'Humas & Media', 'deskripsi' => 'Deskripsi singkat kegiatan yang sudah terlaksana.', 'status' => 'Terlaksana', 'publik' => true],
                    ['nama' => 'Program Kerja 3 (contoh)', 'tanggal' => 'Mei 2026', 'divisi' => 'Inti', 'deskripsi' => 'Deskripsi singkat kegiatan yang sudah terlaksana.', 'status' => 'Terlaksana', 'publik' => true],
                ],
                'berita' => [
                    ['judul' => 'Judul Berita 1 (contoh)', 'tanggal' => '10 Nov 2026', 'ringkasan' => 'Ringkasan berita singkat tampil di sini.', 'isi' => ['Paragraf isi berita lengkap (contoh).', 'Paragraf lanjutan berita.']],
                    ['judul' => 'Judul Berita 2 (contoh)', 'tanggal' => '02 Nov 2026', 'ringkasan' => 'Ringkasan berita singkat tampil di sini.', 'isi' => ['Paragraf isi berita lengkap (contoh).', 'Paragraf lanjutan berita.']],
                    ['judul' => 'Judul Berita 3 (contoh)', 'tanggal' => '25 Okt 2026', 'ringkasan' => 'Ringkasan berita singkat tampil di sini.', 'isi' => ['Paragraf isi berita lengkap (contoh).', 'Paragraf lanjutan berita.']],
                ],
                'galeri' => [
                    ['judul' => 'Dokumentasi Kegiatan 1 (contoh)', 'tanggal' => 'Mar 2026'],
                    ['judul' => 'Dokumentasi Kegiatan 2 (contoh)', 'tanggal' => 'Mei 2026'],
                    ['judul' => 'Dokumentasi Kegiatan 3 (contoh)', 'tanggal' => 'Agu 2026'],
                ],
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
}
