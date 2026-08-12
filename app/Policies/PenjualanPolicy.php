<?php

namespace App\Policies;

use App\Models\Penjualan;
use App\Models\User;

class PenjualanPolicy
{
    /**
     * Menentukan apakah user bisa melihat detail transaksi
     */
    public function view(User $user, Penjualan $penjualan): bool
    {
        return $user->role->name === 'admin';
    }

    /**
     * Menentukan apakah user bisa mengedit transaksi
     */
    public function update(User $user, Penjualan $penjualan): bool
    {
        // Hanya Admin yang bisa edit, DAN status transaksi harus 'open'
        return $user->role->name === 'admin' 
            && strtolower($penjualan->status) === 'open';
    }

    /**
     * Menentukan apakah user bisa menghapus transaksi
     */
    public function delete(User $user, Penjualan $penjualan): bool
    {
        return $user->role->name === 'admin' 
            && strtolower($penjualan->status) === 'open';
    }
}