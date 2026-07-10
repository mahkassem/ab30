<?php

namespace Database\Seeders;

use App\Models\Wallet;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Balances are in MINOR UNITS (cents). See README for the test scenarios
     * each wallet is meant to support.
     */
    public function run(): void
    {
        Wallet::create(['name' => 'Alpha',   'currency' => 'USD', 'balance' => 100000]); // #1  $1,000.00
        Wallet::create(['name' => 'Bravo',   'currency' => 'USD', 'balance' => 25000]);  // #2    $250.00
        Wallet::create(['name' => 'Charlie', 'currency' => 'EUR', 'balance' => 100000]); // #3  €1,000.00 (currency-mismatch tests)
        Wallet::create(['name' => 'Delta',   'currency' => 'USD', 'balance' => 5000]);   // #4     $50.00 (exact-balance edge for the concurrency trap)
    }
}
