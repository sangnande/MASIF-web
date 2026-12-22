<?php

namespace App\Policies;

class TransaksiKeuanganPolicy extends PermissionPolicy
{
    protected function permissionMap(): array
    {
        // TODO-VALIDASI: transaksi hanya dibatalkan, bukan dihapus permanen.
        return [
            'viewAny' => 'keuangan.view', 'view' => 'keuangan.view',
            'create' => 'transaksi.manage', 'update' => 'transaksi.manage',
            'cancel' => 'transaksi.cancel',
        ];
    }
}
