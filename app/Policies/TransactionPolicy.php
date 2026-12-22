<?php

namespace App\Policies;

use App\Models\Transaction;
use App\Models\User;

class TransactionPolicy
{
    /**
     * Hanya pemilik yang boleh melihat transaksi.
     */
    public function view(User $user, Transaction $transaction): bool
    {
        return $transaction->user()->is($user);
    }

    /**
     * Hanya pemilik yang boleh mengubah transaksi.
     */
    public function update(User $user, Transaction $transaction): bool
    {
        return $transaction->user()->is($user);
    }

    /**
     * Hanya pemilik yang boleh menghapus transaksi.
     */
    public function delete(User $user, Transaction $transaction): bool
    {
        return $transaction->user()->is($user);
    }
}
