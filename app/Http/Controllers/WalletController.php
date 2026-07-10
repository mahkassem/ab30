<?php

namespace App\Http\Controllers;

use App\Exceptions\AppException;
use App\Services\WalletService;

class WalletController extends Controller
{
    public function __construct(private readonly WalletService $walletService) {}

    public function list()
    {
        return response()->json($this->walletService->getAll());
    }

    public function getById(string $id)
    {
        return response()->json($this->walletService->getById($this->parseId($id)));
    }

    private function parseId(string $id): int
    {
        if (! ctype_digit($id) || (int) $id <= 0) {
            throw new AppException(400, 'Invalid wallet id');
        }

        return (int) $id;
    }
}
