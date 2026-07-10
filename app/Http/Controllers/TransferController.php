<?php

namespace App\Http\Controllers;

use App\Exceptions\AppException;
use App\Services\TransferService;
use Illuminate\Http\Request;

class TransferController extends Controller
{
    public function __construct(private readonly TransferService $transferService) {}

    public function create(Request $request)
    {
        $input = [
            'sourceWalletId' => $request->input('sourceWalletId'),
            'destWalletId' => $request->input('destWalletId'),
            'amount' => $request->input('amount'),
            'currency' => $request->input('currency'),
            'idempotencyKey' => $request->header('Idempotency-Key'),
        ];

        // Minimal presence checks. You may harden validation as you see fit —
        // the interesting rules (funds, currency, idempotency) live in TransferService.
        if (! is_int($input['sourceWalletId']) || ! is_int($input['destWalletId'])) {
            throw new AppException(400, 'sourceWalletId and destWalletId are required integers');
        }

        return response()->json($this->transferService->transfer($input), 201);
    }
}
