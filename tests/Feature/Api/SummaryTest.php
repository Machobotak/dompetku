<?php

namespace Tests\Feature\Api;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SummaryTest extends TestCase
{
    use RefreshDatabase;

    public function test_returns_totals_of_all_own_transactions(): void
    {
        $this->actingAsUserWithTransactions();
        Transaction::factory()->create();

        $this->getJson('/api/summary')->assertOk()->assertExactJson([
            'message' => 'Ringkasan keuangan',
            'data' => ['month' => null, 'income' => 1500000, 'expense' => 50000.5, 'balance' => 1449999.5],
        ]);
    }

    public function test_month_filter_counts_first_and_last_day_of_that_month_only(): void
    {
        $this->actingAsUserWithTransactions();

        $this->getJson('/api/summary?month=2026-11')->assertOk()->assertJsonPath('data', [
            'month' => '2026-11', 'income' => 1000000, 'expense' => 20000.5, 'balance' => 979999.5,
        ]);
    }

    public function test_returns_zero_totals_when_there_are_no_transactions(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->getJson('/api/summary')->assertOk()->assertJsonPath('data', [
            'month' => null, 'income' => 0, 'expense' => 0, 'balance' => 0,
        ]);
    }

    public function test_returns_422_when_month_format_is_invalid(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->getJson('/api/summary?month=desember')
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['month' => 'Bulan harus berformat YYYY-MM, misalnya 2026-12']);
    }

    public function test_returns_401_without_login(): void
    {
        $this->getJson('/api/summary')->assertUnauthorized();
    }

    private function actingAsUserWithTransactions(): void
    {
        $user = User::factory()->create();
        $income = Category::factory()->for($user)->create(['type' => 'income']);
        $expense = Category::factory()->for($user)->create(['type' => 'expense']);

        foreach ([
            [$income, 1000000, '2026-11-01'],
            [$expense, 20000.50, '2026-11-30'],
            [$income, 500000, '2026-12-01'],
            [$expense, 30000, '2026-10-31'],
        ] as [$category, $amount, $date]) {
            Transaction::factory()->for($category)->create(['amount' => $amount, 'date' => $date]);
        }

        Sanctum::actingAs($user);
    }
}
