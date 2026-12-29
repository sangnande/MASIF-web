<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Divisi;
use App\Models\Jabatan;
use App\Models\Keanggotaan;
use App\Models\Periode;
use App\Models\User;
use Illuminate\Database\Seeder;

class PengkaderanDevelopmentSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            $this->command?->warn('PengkaderanDevelopmentSeeder hanya boleh dijalankan pada local/testing.');

            return;
        }

        $periode = Periode::query()
            ->where('status', 'aktif')
            ->first()
            ?? Periode::query()->create([
                'nama_periode' => '2026/2027',
                'tanggal_mulai' => '2026-01-01',
                'tanggal_selesai' => '2026-12-31',
                'status' => 'aktif',
            ]);

        $divisi = Divisi::query()->updateOrCreate(
            [
                'id_periode' => $periode->id_periode,
                'nama_divisi' => 'Divisi Pengembangan',
            ],
            [
                'deskripsi' => 'Divisi development untuk pengujian pengkaderan.',
            ]
        );

        $jabatan = Jabatan::query()->updateOrCreate(
            [
                'id_periode' => $periode->id_periode,
                'nama_jabatan' => 'Anggota',
            ],
            [
                'deskripsi' => 'Jabatan development untuk pengujian pengkaderan.',
            ]
        );

        $members = [
            [
                'nim' => 'DEV-ANGGOTA-001',
                'nama' => 'Anggota Development 1',
                'status_anggota' => 'aktif',
                'status_keanggotaan' => 'aktif',
            ],
            [
                'nim' => 'DEV-ANGGOTA-002',
                'nama' => 'Anggota Development 2',
                'status_anggota' => 'aktif',
                'status_keanggotaan' => 'aktif',
            ],
            [
                'nim' => 'DEV-ANGGOTA-003',
                'nama' => 'Anggota Development 3',
                'status_anggota' => 'aktif',
                'status_keanggotaan' => 'aktif',
            ],
            [
                'nim' => 'DEV-ANGGOTA-004',
                'nama' => 'Anggota Development Nonaktif Keanggotaan',
                'status_anggota' => 'aktif',
                'status_keanggotaan' => 'nonaktif',
            ],
            [
                'nim' => 'DEV-ANGGOTA-005',
                'nama' => 'Anggota Development Nonaktif Anggota',
                'status_anggota' => 'nonaktif',
                'status_keanggotaan' => 'aktif',
            ],
        ];

        foreach ($members as $index => $member) {
            $number = $index + 1;
            $email = "dev.pengkaderan.{$number}@example.test";
            $username = "dev_pengkad_{$number}";

            $user = User::query()->updateOrCreate(
                ['email' => $email],
                [
                    'name' => $member['nama'],
                    'username' => $username,
                    'password' => 'password',
                    'nim' => $member['nim'],
                    'angkatan' => 2026,
                    'status' => 'approved',
                    'status_akun' => 'aktif',
                    'email_verified_at' => now(),
                ]
            );

            $anggota = Anggota::query()->updateOrCreate(
                ['nim' => $member['nim']],
                [
                    'id_user' => $user->id,
                    'nama' => $member['nama'],
                    'status_anggota' => $member['status_anggota'],
                ]
            );

            Keanggotaan::query()->updateOrCreate(
                [
                    'id_anggota' => $anggota->id_anggota,
                    'id_periode' => $periode->id_periode,
                ],
                [
                    'id_divisi' => $divisi->id_divisi,
                    'id_jabatan' => $jabatan->id_jabatan,
                    'tanggal_mulai' => $periode->tanggal_mulai,
                    'tanggal_selesai' => null,
                    'status' => $member['status_keanggotaan'],
                ]
            );
        }

        $this->command?->info(
            'Pengkaderan development data siap. '
            .'Checkbox peserta akan menampilkan anggota aktif dengan keanggotaan aktif '
            .'pada periode aktif.'
        );
    }
}
