<?php

namespace App\Http\Controllers;

use App\Exceptions\AppException;
use App\Models\LedgerEntry;
use Illuminate\Http\Request;

/**
 * Simulates an EXTERNAL ledger service that lives in another system.
 * Your transfer code should call it over HTTP (see App\Services\LedgerClient).
 *
 * Failure injection (configure in .env):
 *   LEDGER_SIMULATE_FAILURE=true   -> every call returns 500
 *   LEDGER_LATENCY_MS=6000         -> every call sleeps this long (simulate a timeout)
 *
 * Do not modify this controller — it represents a system you don't own.
 */
class LedgerController extends Controller
{
    public function store(Request $request)
    {
        $latencyMs = (int) config('services.ledger.latency_ms');
        if ($latencyMs > 0) {
            usleep($latencyMs * 1000);
        }

        if (filter_var(config('services.ledger.simulate_failure'), FILTER_VALIDATE_BOOL)) {
            throw new AppException(500, 'Ledger service unavailable');
        }

        $entry = LedgerEntry::create([
            'source_wallet_id' => $request->input('sourceWalletId'),
            'dest_wallet_id' => $request->input('destWalletId'),
            'amount' => $request->input('amount'),
            'currency' => $request->input('currency'),
            'reference' => $request->input('reference'),
        ]);

        return response()->json($entry, 201);
    }

    public function index()
    {
        return response()->json(LedgerEntry::orderBy('id', 'desc')->get());
    }
}
