<?php

namespace Tests\Feature;

use App\Models\Loan;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class RequestedLoansSeederTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_demo_loan_seeder_uses_only_supported_statuses(): void
    {
        $this->seed(DatabaseSeeder::class);

        $statuses = Loan::query()
            ->distinct()
            ->orderBy('status')
            ->pluck('status')
            ->all();

        $this->assertSame(['active', 'pending'], $statuses);
    }
}
