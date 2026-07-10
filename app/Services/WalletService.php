<?php

namespace App\Services;

use App\Exceptions\AppException;
use App\Repositories\WalletRepository;

class WalletService
{
    public function __construct(private readonly WalletRepository $walletRepository) {}

    public function getAll(): array
    {
        return $this->walletRepository->findAll();
    }

    public function getById(int $id): array
    {
        $wallet = $this->walletRepository->findById($id);
        if (! $wallet) {
            throw new AppException(404, 'Wallet not found');
        }

        return $wallet;
    }
}
