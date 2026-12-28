<?php

namespace App\Support;

class AuditLogPresenter
{
    public function activityLabel(?string $action): string
    {
        $labels = [
            'anggaran.created' => 'Membuat Anggaran',
            'anggaran.updated' => 'Mengubah Anggaran',
            'anggaran.cancelled' => 'Membatalkan Anggaran',
            'anggaran.deleted' => 'Menghapus Anggaran',
            'transaksi.created' => 'Membuat Transaksi Keuangan',
            'transaksi.updated' => 'Mengubah Transaksi Keuangan',
            'transaksi.cancelled' => 'Membatalkan Transaksi Keuangan',
            'transaksi.deleted' => 'Menghapus Transaksi Keuangan',
            'iuran_kas.created' => 'Membuat Data Iuran Kas',
            'iuran_kas.updated' => 'Mengubah Data Iuran Kas',
            'iuran_kas.cancelled' => 'Membatalkan Iuran Kas',
            'iuran_kas.deleted' => 'Menghapus Data Iuran Kas',
            'iuran.pembayaran.dicatat' => 'Mencatat Pembayaran Iuran Kas',
            'iuran.pembayaran.transaksi_dibatalkan' => 'Membatalkan Pembayaran Iuran Kas',
            'role.assigned' => 'Menetapkan Role',
            'role.changed' => 'Mengubah Role',
            'role.revoked' => 'Mencabut Role',
        ];

        if ($action !== null && isset($labels[$action])) {
            return $labels[$action];
        }

        return $action === null || trim($action) === ''
            ? '-'
            : 'Aktivitas Tidak Dikenal';
    }

    public function entityLabel(?string $entityType): string
    {
        if (! $entityType) {
            return '-';
        }

        $labels = [
            'Anggaran' => 'Anggaran',
            'TransaksiKeuangan' => 'Transaksi Keuangan',
            'IuranKas' => 'Iuran Kas',
            'IuranKasPembayaran' => 'Pembayaran Iuran Kas',
            'User' => 'Pengguna',
            'Role' => 'Role',
        ];

        $className = str_replace('\\', '/', trim($entityType));
        $className = basename($className);

        return $labels[$className] ?? 'Objek Sistem';
    }

    public function snapshot(mixed $state, ?string $action = null, string $side = 'after'): string
    {
        if ($side === 'before' && str_contains((string) $action, '.created')) {
            return '-';
        }

        $data = $this->decodeData($state);
        if ($data === null || $data === []) {
            return '-';
        }

        $lines = [];
        foreach ($data as $key => $value) {
            if (! is_string($key) || $this->isTechnicalKey($key)) {
                continue;
            }

            $lines[] = $this->attributeLabel($key).': '.$this->formatValue($key, $value);
        }

        return $lines === [] ? '-' : implode(' • ', $lines);
    }

    public function context(mixed $state): string
    {
        $data = $this->decodeData($state);
        if ($data === null || $data === []) {
            return '-';
        }

        $allowed = [
            'alasan_pembatalan',
            'metode_pembayaran',
            'jumlah_bayar',
            'tanggal_pembayaran',
            'keterangan',
        ];

        $lines = [];
        foreach ($allowed as $key) {
            if (! array_key_exists($key, $data)) {
                continue;
            }

            $lines[] = $this->attributeLabel($key).': '.$this->formatValue($key, $data[$key]);
        }

        return $lines === [] ? '-' : implode(' • ', $lines);
    }

    private function decodeData(mixed $state): ?array
    {
        if (is_array($state)) {
            return $state;
        }

        if (! is_string($state) || trim($state) === '') {
            return null;
        }

        $decoded = json_decode($state, true);

        return is_array($decoded) ? $decoded : null;
    }

    private function isTechnicalKey(string $key): bool
    {
        return in_array($key, [
            'actor_user_id',
            'target_user_id',
            'entity_type',
            'entity_id',
            'recorded_by',
            'cancelled_by',
            'created_at',
            'updated_at',
        ], true);
    }

    private function attributeLabel(string $key): string
    {
        return [
            'sumber_dana' => 'Sumber Dana',
            'jumlah_anggaran' => 'Jumlah Anggaran',
            'keterangan' => 'Keterangan',
            'status' => 'Status',
            'alasan_pembatalan' => 'Alasan Pembatalan',
            'tanggal_transaksi' => 'Tanggal Transaksi',
            'jenis_transaksi' => 'Jenis Transaksi',
            'jumlah' => 'Jumlah',
            'deskripsi' => 'Deskripsi',
            'anggaran_id' => 'Anggaran Terkait',
            'jumlah_bayar' => 'Jumlah Pembayaran',
            'total_dibayar' => 'Total Dibayar',
            'jumlah_tagihan' => 'Jumlah Tagihan',
            'tanggal_pembayaran' => 'Tanggal Pembayaran',
            'cancelled_at' => 'Dibatalkan Pada',
            'metode_pembayaran' => 'Metode Pembayaran',
            'bulan' => 'Bulan',
            'tahun' => 'Tahun',
            'role_id' => 'Role',
            'role_ids' => 'Role',
            'new_role_id' => 'Role Baru',
            'previous_role_ids' => 'Role Sebelumnya',
        ][$key] ?? ucwords(str_replace('_', ' ', $key));
    }

    private function formatValue(string $key, mixed $value): string
    {
        if ($value === null || $value === '') {
            return '-';
        }

        if (is_bool($value)) {
            return $value ? 'Ya' : 'Tidak';
        }

        if (is_array($value) || is_object($value)) {
            return '-';
        }

        if (in_array($key, [
            'jumlah',
            'jumlah_anggaran',
            'jumlah_bayar',
            'total_dibayar',
            'jumlah_tagihan',
        ], true) && is_numeric($value)) {
            return 'Rp '.number_format((float) $value, 0, ',', '.');
        }

        if (in_array($key, ['tanggal_transaksi', 'tanggal_pembayaran', 'cancelled_at'], true)
            && is_string($value)) {
            try {
                return \Illuminate\Support\Carbon::parse($value)->translatedFormat('d/m/Y');
            } catch (\Throwable) {
                return (string) $value;
            }
        }

        if ($key === 'status') {
            return [
                'aktif' => 'Aktif',
                'dibatalkan' => 'Dibatalkan',
                'valid' => 'Valid',
                'lunas' => 'Lunas',
                'sebagian' => 'Sebagian',
                'belum_bayar' => 'Belum Bayar',
            ][(string) $value] ?? (string) $value;
        }

        if ($key === 'jenis_transaksi') {
            return [
                'pemasukan' => 'Pemasukan',
                'pengeluaran' => 'Pengeluaran',
            ][(string) $value] ?? (string) $value;
        }

        return (string) $value;
    }
}
