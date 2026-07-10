<?php

namespace App\Repositories;

use App\Models\Wallet;

class WalletRepository
{
    public function toWallet(Wallet $row): array
    {
        return [
            'id' => $row->id,
            'name' => $row->name,
            'currency' => $row->currency,
            'balance' => $row->balance, // minor units
            'createdAt' => $row->created_at,
            'updatedAt' => $row->updated_at,
        ];
    }

    public function findAll(): array
    {
        return Wallet::orderBy('id')->get()
            ->map(fn (Wallet $w) => $this->toWallet($w))->all();
    }

    public function findById(int $id): ?array
    {
        $wallet = Wallet::find($id);

        return $wallet ? $this->toWallet($wallet) : null;
    }

    /**
     * Returns the Eloquent model (or null). Useful when you need the live row
     * inside a transaction.
     */
    public function find(int $id): ?Wallet
    {
        return Wallet::find($id);
    }
}
