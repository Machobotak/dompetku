<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_transaction_is_reachable_from_its_user_and_category(): void
    {
        $transaction = Transaction::factory()->create();

        $this->assertTrue($transaction->user->transactions->contains($transaction));
        $this->assertTrue($transaction->category->transactions->contains($transaction));
        $this->assertTrue($transaction->user->categories->contains($transaction->category));
        $this->assertTrue($transaction->category->user->is($transaction->user));
    }

    public function test_category_with_transactions_cannot_be_deleted(): void
    {
        $transaction = Transaction::factory()->create();

        $this->assertThrows(fn () => $transaction->category->delete(), QueryException::class);

        $this->assertModelExists($transaction->category);
        $this->assertModelExists($transaction);
    }

    public function test_category_without_transactions_can_be_deleted(): void
    {
        $category = Category::factory()->create();

        $category->delete();

        $this->assertModelMissing($category);
    }

    public function test_deleting_user_removes_their_categories_and_transactions(): void
    {
        $transaction = Transaction::factory()->create();

        $category = $transaction->category;

        $transaction->user->delete();

        $this->assertModelMissing($transaction);
        $this->assertModelMissing($category);
    }

    public function test_seeder_creates_demo_data_without_duplicates_on_rerun(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $demoUser = User::sole();

        $this->assertSame(6, $demoUser->categories()->count());
        $this->assertSame(30, $demoUser->transactions()->count());
    }
}
