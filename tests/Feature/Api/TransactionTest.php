<?php

namespace Tests\Feature\Api;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class TransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_only_own_transactions_newest_first_with_meta(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->for($user)->create(['name' => 'Gaji', 'type' => 'income']);

        $old = Transaction::factory()->for($category)->create(['date' => '2026-11-01', 'amount' => 1000, 'note' => 'Pertama']);
        $new = Transaction::factory()->for($category)->create(['date' => '2026-12-01', 'amount' => 2000, 'note' => 'Kedua']);
        Transaction::factory()->create(['note' => 'Milik orang lain']);

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/transactions')->assertOk();

        $response->assertJsonPath('message', 'Daftar transaksi');
        $this->assertSame([$new->id, $old->id], $response->json('data.*.id'));
        $this->assertSame(['Kedua', 'Pertama'], $response->json('data.*.note'));
        $response->assertJsonPath('meta', [
            'current_page' => 1,
            'per_page' => 15,
            'total' => 2,
            'last_page' => 1,
        ]);
    }

    public function test_index_search_matches_note_or_category_name(): void
    {
        $user = User::factory()->create();
        $salary = Category::factory()->for($user)->create(['name' => 'Gaji']);
        $food = Category::factory()->for($user)->create(['name' => 'Makan']);
        Transaction::factory()->for($salary)->create(['note' => 'Belanja bulanan']);
        Transaction::factory()->for($food)->create(['note' => 'Sarapan']);
        Sanctum::actingAs($user);

        $this->getJson('/api/transactions?search=belanja')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.note', 'Belanja bulanan');

        $this->getJson('/api/transactions?search=makan')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.note', 'Sarapan');
    }

    public function test_index_filters_by_category_type_and_month(): void
    {
        $user = User::factory()->create();
        $income = Category::factory()->for($user)->create(['type' => 'income']);
        $expense = Category::factory()->for($user)->create(['type' => 'expense']);

        $novIncome = Transaction::factory()->for($income)->create(['date' => '2026-11-15']);
        $decIncome = Transaction::factory()->for($income)->create(['date' => '2026-12-05']);
        $novExpense = Transaction::factory()->for($expense)->create(['date' => '2026-11-20']);
        Sanctum::actingAs($user);

        $this->getJson('/api/transactions?category_id='.$income->id)
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.*.id', [$decIncome->id, $novIncome->id]);

        $this->getJson('/api/transactions?type=expense')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $novExpense->id);

        $this->getJson('/api/transactions?month=2026-11')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.*.id', [$novExpense->id, $novIncome->id]);
    }

    public function test_index_paginates_results(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->for($user)->create();
        Transaction::factory()->for($category)->count(5)->create();
        Sanctum::actingAs($user);

        $this->getJson('/api/transactions?per_page=2')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('meta.per_page', 2)
            ->assertJsonPath('meta.total', 5)
            ->assertJsonPath('meta.last_page', 3);
    }

    #[TestWith(['type', 'tabungan', 'Tipe harus income atau expense'])]
    #[TestWith(['month', 'desember', 'Bulan harus berformat YYYY-MM, misalnya 2026-12'])]
    #[TestWith(['month', '2026-13', 'Bulan harus berformat YYYY-MM, misalnya 2026-12'])]
    #[TestWith(['per_page', '0', 'Jumlah per halaman minimal 1'])]
    #[TestWith(['per_page', '101', 'Jumlah per halaman maksimal 100'])]
    #[TestWith(['per_page', 'banyak', 'Jumlah per halaman harus berupa angka'])]
    #[TestWith(['category_id', 'abc', 'Kategori tidak valid'])]
    #[TestWith(['page', '0', 'Halaman minimal 1'])]
    #[TestWith(['page', 'x', 'Halaman harus berupa angka'])]
    public function test_index_returns_422_when_filter_is_invalid(string $param, string $value, string $message): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->getJson("/api/transactions?{$param}={$value}")
            ->assertUnprocessable()
            ->assertOnlyJsonValidationErrors([$param => $message]);
    }

    public function test_index_returns_422_when_search_is_too_long(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->getJson('/api/transactions?search='.str_repeat('a', 256))
            ->assertUnprocessable()
            ->assertOnlyJsonValidationErrors(['search' => 'Pencarian maksimal 255 karakter']);
    }

    public function test_store_creates_transaction_for_the_logged_in_user_and_returns_201(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->for($user)->create(['name' => 'Gaji', 'type' => 'income']);
        $otherUser = User::factory()->create();
        Sanctum::actingAs($user);

        $payload = [
            'category_id' => $category->id,
            'amount' => 250000.50,
            'date' => '2026-12-25',
            'note' => 'Gaji Desember',
            'user_id' => $otherUser->id,
        ];

        $this->postJson('/api/transactions', $payload)
            ->assertCreated()
            ->assertJsonPath('message', 'Transaksi berhasil ditambahkan')
            ->assertJsonPath('data.category.name', 'Gaji')
            ->assertJsonPath('data.amount', 250000.5)
            ->assertJsonPath('data.date', '2026-12-25')
            ->assertJsonPath('data.note', 'Gaji Desember');

        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'category_id' => $category->id,
            'amount' => '250000.50',
            'date' => '2026-12-25',
            'note' => 'Gaji Desember',
        ]);
        $this->assertDatabaseCount('transactions', 1);
    }

    public function test_store_returns_422_when_payload_is_empty(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/transactions')
            ->assertUnprocessable()
            ->assertExactJson([
                'message' => 'Data tidak valid',
                'errors' => [
                    'category_id' => ['Kategori wajib dipilih'],
                    'amount' => ['Nominal wajib diisi'],
                    'date' => ['Tanggal wajib diisi'],
                ],
            ]);

        $this->assertDatabaseEmpty('transactions');
    }

    #[TestWith(['amount', 'gratis', 'Nominal harus berupa angka'])]
    #[TestWith(['amount', '0', 'Nominal harus lebih dari 0'])]
    #[TestWith(['amount', '-100', 'Nominal harus lebih dari 0'])]
    #[TestWith(['amount', '1.999', 'Nominal maksimal 2 angka di belakang koma'])]
    #[TestWith(['date', '25-12-2026', 'Tanggal harus berformat YYYY-MM-DD, misalnya 2026-12-25'])]
    #[TestWith(['note', 12345, 'Catatan harus berupa teks'])]
    public function test_store_returns_422_when_value_is_invalid(string $field, mixed $value, string $message): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->for($user)->create();
        Sanctum::actingAs($user);

        $payload = ['category_id' => $category->id, 'amount' => 5000, 'date' => '2026-12-25', 'note' => 'Catatan'];
        $payload[$field] = $value;

        $this->postJson('/api/transactions', $payload)
            ->assertUnprocessable()
            ->assertOnlyJsonValidationErrors([$field => $message]);

        $this->assertDatabaseEmpty('transactions');
    }

    public function test_store_returns_422_when_category_belongs_to_another_user(): void
    {
        $category = Category::factory()->create();
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/transactions', [
            'category_id' => $category->id,
            'amount' => 5000,
            'date' => '2026-12-25',
        ])->assertUnprocessable()->assertOnlyJsonValidationErrors(['category_id' => 'Kategori tidak ditemukan']);

        $this->assertDatabaseEmpty('transactions');
    }

    public function test_show_returns_own_transaction(): void
    {
        $transaction = Transaction::factory()->create();
        Sanctum::actingAs($transaction->user);

        $this->getJson("/api/transactions/{$transaction->id}")
            ->assertOk()
            ->assertJsonPath('message', 'Detail transaksi')
            ->assertJsonPath('data.id', $transaction->id)
            ->assertJsonPath('data.category.id', $transaction->category_id);
    }

    public function test_update_changes_own_transaction(): void
    {
        $transaction = Transaction::factory()->create(['note' => 'Lama']);
        $newCategory = Category::factory()->for($transaction->user)->create();
        Sanctum::actingAs($transaction->user);

        $changes = ['category_id' => $newCategory->id, 'amount' => 999, 'date' => '2026-12-31', 'note' => 'Baru'];

        $this->putJson("/api/transactions/{$transaction->id}", $changes)
            ->assertOk()
            ->assertJsonPath('message', 'Transaksi berhasil diubah')
            ->assertJsonPath('data.amount', 999)
            ->assertJsonPath('data.note', 'Baru')
            ->assertJsonPath('data.category.id', $newCategory->id);

        $this->assertDatabaseHas('transactions', ['id' => $transaction->id, ...$changes]);
    }

    public function test_update_returns_422_when_payload_is_empty(): void
    {
        $transaction = Transaction::factory()->create();
        Sanctum::actingAs($transaction->user);

        $this->putJson("/api/transactions/{$transaction->id}")
            ->assertUnprocessable()
            ->assertExactJson([
                'message' => 'Data tidak valid',
                'errors' => [
                    'category_id' => ['Kategori wajib dipilih'],
                    'amount' => ['Nominal wajib diisi'],
                    'date' => ['Tanggal wajib diisi'],
                ],
            ]);
    }

    public function test_destroy_deletes_own_transaction_and_returns_204(): void
    {
        $transaction = Transaction::factory()->create();
        Sanctum::actingAs($transaction->user);

        $this->deleteJson("/api/transactions/{$transaction->id}")->assertNoContent();

        $this->assertModelMissing($transaction);
    }

    #[TestWith(['GET'])]
    #[TestWith(['PUT'])]
    #[TestWith(['DELETE'])]
    public function test_returns_403_for_transaction_of_another_user(string $method): void
    {
        $transaction = Transaction::factory()->create(['note' => 'Rahasia']);
        Sanctum::actingAs(User::factory()->create());

        $this->json($method, "/api/transactions/{$transaction->id}")
            ->assertForbidden()
            ->assertExactJson(['message' => 'Kamu tidak punya akses ke data ini']);

        $this->assertModelExists($transaction);
    }

    public function test_returns_404_when_transaction_does_not_exist(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->getJson('/api/transactions/999')
            ->assertNotFound()
            ->assertExactJson(['message' => 'Data tidak ditemukan']);
    }

    #[TestWith(['GET', '/api/transactions'])]
    #[TestWith(['POST', '/api/transactions'])]
    #[TestWith(['GET', '/api/transactions/1'])]
    #[TestWith(['PUT', '/api/transactions/1'])]
    #[TestWith(['DELETE', '/api/transactions/1'])]
    public function test_returns_401_without_login(string $method, string $uri): void
    {
        $this->json($method, $uri)->assertUnauthorized();
    }
}
