<?php

namespace App\Services;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

/**
 * Thin HTTP client for the external ledger service. The boilerplate is provided;
 * how (and whether) you handle timeouts, retries, and failures is part of the task.
 */
class LedgerClient
{
    public function record(array $entry): Response
    {
        return Http::post(config('services.ledger.url') . '/ledger/entries', $entry);
    }
}
