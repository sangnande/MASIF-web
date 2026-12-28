<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\IuranKas;
use App\Models\IuranKasPembayaran;
use App\Models\TransaksiKeuangan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class IuranKasService
{
    public function sinkronkanStatusPembayaran(IuranKas $iuranKas): IuranKas
    {
        $iuran = IuranKas::query()
            ->whereKey($iuranKas->getKey())
            ->lockForUpdate()
            ->firstOrFail();

        $totalDibayar = IuranKasPembayaran::query()
            ->where('iuran_kas_id', $iuran->getKey())
            ->whereHas('transaksiKeuangan', function ($query): void {
                $query->where('status', 'valid');
            })
            ->sum('jumlah_bayar');

        $totalCents = (int) round((float) $totalDibayar * 100);
        $tagihanCents = (int) round((float) $iuran->jumlah_tagihan * 100);

        $status = match (true) {
            $totalCents <= 0 => 'belum_bayar',
            $totalCents >= $tagihanCents => 'lunas',
            default => 'sebagian',
        };

        $iuran->update([
            'total_dibayar' => number_format($totalCents / 100, 2, '.', ''),
            'status' => $status,
        ]);

        return $iuran->fresh();
    }

    public function catatPembayaran(
        IuranKas $iuranKas,
        array $data
    ): IuranKasPembayaran {
        $validated = Validator::make($data, [
            'idempotency_key' => ['required', 'uuid'],
            'tanggal_pembayaran' => ['required', 'date'],
            'jumlah_bayar' => ['required', 'numeric', 'min:0.01'],
            'metode_pembayaran' => ['nullable', 'string', 'max:50'],
            'keterangan' => ['nullable', 'string', 'max:2000'],
        ])->validate();

        return DB::transaction(function () use ($iuranKas, $validated) {

            // Cegah pencatatan ulang dengan UUID yang sama.
            $pembayaranSebelumnya = IuranKasPembayaran::query()
                ->where('idempotency_key', $validated['idempotency_key'])
                ->first();

            if ($pembayaranSebelumnya !== null) {
                if ((int) $pembayaranSebelumnya->iuran_kas_id !== (int) $iuranKas->id) {
                    throw ValidationException::withMessages([
                        'idempotency_key' => 'Token pembayaran sudah digunakan untuk tagihan lain.',
                    ]);
                }

                return $pembayaranSebelumnya;
            }

            $iuran = IuranKas::query()
                ->lockForUpdate()
                ->findOrFail($iuranKas->id);

            $jumlahTagihan = (int) round(
                (float) $iuran->jumlah_tagihan * 100
            );

            $totalSebelumnya = (int) round(
                (float) $iuran->total_dibayar * 100
            );

            $jumlahBayar = (int) round(
                (float) $validated['jumlah_bayar'] * 100
            );

            if ($jumlahBayar <= 0) {
                throw ValidationException::withMessages([
                    'jumlah_bayar' => 'Jumlah pembayaran harus lebih dari nol.',
                ]);
            }

            if (($totalSebelumnya + $jumlahBayar) > $jumlahTagihan) {
                throw ValidationException::withMessages([
                    'jumlah_bayar' => 'Pembayaran melebihi sisa tagihan.',
                ]);
            }

            $totalBaru = $totalSebelumnya + $jumlahBayar;

            $statusSebelumnya = $iuran->status;

            $statusBaru = match (true) {
                $totalBaru >= $jumlahTagihan => 'lunas',
                $totalBaru > 0 => 'sebagian',
                default => 'belum_bayar',
            };

            // Buat satu transaksi pemasukan.
            $transaksi = TransaksiKeuangan::create([
                'anggaran_id' => null,
                'tanggal_transaksi' => $validated['tanggal_pembayaran'],
                'jenis_transaksi' => 'pemasukan',
                'jumlah' => number_format($jumlahBayar / 100, 2, '.', ''),
                'deskripsi' => 'Pembayaran iuran kas anggota ID '
                    . $iuran->user_id
                    . ' untuk '
                    . $this->namaBulan($iuran->bulan)
                    . ' '
                    . $iuran->tahun,
                'status' => 'valid',
                'recorded_by' => Auth::id(),
            ]);

            // Simpan riwayat beserta UUID.
            $pembayaran = IuranKasPembayaran::create([
                'iuran_kas_id' => $iuran->id,
                'transaksi_keuangan_id' => $transaksi->id,
                'idempotency_key' => $validated['idempotency_key'],
                'tanggal_pembayaran' => $validated['tanggal_pembayaran'],
                'jumlah_bayar' => number_format($jumlahBayar / 100, 2, '.', ''),
                'metode_pembayaran' => $validated['metode_pembayaran'] ?? null,
                'keterangan' => $validated['keterangan'] ?? null,
                'recorded_by' => Auth::id(),
            ]);

            // Perbarui total dan status tagihan.
            $iuran->update([
                'total_dibayar' => number_format($totalBaru / 100, 2, '.', ''),
                'status' => $statusBaru,
            ]);

            // Catat aktivitas ke Audit Log.
            AuditLog::create([
                'actor_user_id' => Auth::id(),
                'action' => 'iuran.pembayaran.dicatat',
                'entity_type' => IuranKas::class,
                'entity_id' => $iuran->id,
                'before' => [
                    'total_dibayar' => number_format(
                        $totalSebelumnya / 100,
                        2,
                        '.',
                        ''
                    ),
                    'status' => $statusSebelumnya,
                ],
                'after' => [
                    'total_dibayar' => number_format(
                        $totalBaru / 100,
                        2,
                        '.',
                        ''
                    ),
                    'status' => $statusBaru,
                ],
                'context' => [
                    'pembayaran_id' => $pembayaran->id,
                    'transaksi_keuangan_id' => $transaksi->id,
                    'jumlah_bayar' => number_format(
                        $jumlahBayar / 100,
                        2,
                        '.',
                        ''
                    ),
                ],
                'created_at' => now(),
            ]);

            return $pembayaran;
        });
    }

    private function namaBulan(int $bulan): string
    {
        return [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ][$bulan] ?? 'Tidak diketahui';
    }
}
