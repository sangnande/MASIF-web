<?php

namespace App\Policies;

use App\Models\IuranKasPembayaran;
use App\Models\TransaksiKeuangan;
use App\Models\User;

class TransaksiKeuanganPolicy extends PermissionPolicy
{
    protected function permissionMap(): array
    {
        return [
            'viewAny' => 'keuangan.view',
            'view' => 'keuangan.view',
            'create' => 'transaksi.manage',
            'update' => 'transaksi.manage',
            'cancel' => 'transaksi.cancel',
        ];
    }

    public function update(
        User $user,
        ?TransaksiKeuangan $transaksi = null
    ): bool {
        if ($transaksi !== null) {
            $merupakanPembayaranIuran = IuranKasPembayaran::query()
                ->where('transaksi_keuangan_id', $transaksi->getKey())
                ->exists();

            if ($merupakanPembayaranIuran) {
                return false;
            }
        }

        return parent::update($user);
    }
}