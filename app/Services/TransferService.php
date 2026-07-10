<?php

namespace App\Services;

use App\Exceptions\AppException;
use App\Repositories\WalletRepository;

class TransferService
{
    public function __construct(
        private readonly WalletRepository $walletRepository,
        private readonly LedgerClient $ledgerClient,
    ) {}

    /**
     * TODO (candidate): implement the transfer.
     *
     * Requirements:
     *  - Atomically debit the source wallet and credit the destination (all-or-nothing).
     *  - Never let a balance go negative (insufficient funds).
     *  - Reject: unknown wallet, currency mismatch, non-positive / non-integer amount.
     *  - Concurrency: two simultaneous transfers from the same wallet must not overdraw it.
     *  - Idempotency: repeated requests carrying the same Idempotency-Key must not move
     *    money twice — return the original result.
     *  - On success, record the completed transfer in the ledger via
     *    $this->ledgerClient->record([...]).
     *
     * Use App\Exceptions\AppException($status, $message) for error responses.
     *
     * @param  array  $input  keys: sourceWalletId, destWalletId, amount, currency, idempotencyKey
     */
    public function transfer(array $input): array
    {
        throw new AppException(501, 'POST /transfers is not implemented yet — this is your task.');
    }
}
