<?php

namespace Tests\Feature\Api;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_only_own_categories_sorted_by_name(): void
    {
        $user = User::factory()->create();
        Category::factory()->for($user)->create(['name' => 'Transportasi']);
        Category::factory()->for($user)->create(['name' => 'Makan']);
        Category::factory()->create(['name' => 'Milik orang lain']);
        Sanctum::actingAs($user);

        $response = $this->getJson('/api/categories')->assertOk();

        $this->assertSame(['Makan', 'Transportasi'], $response->json('data.*.name'));
    }

    public function test_store_creates_category_for_the_logged_in_user_and_returns_201(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        Sanctum::actingAs($user);
        $category = ['name' => 'Makan', 'type' => 'expense', 'color' => '#F97316'];

        $this->postJson('/api/categories', [...$category, 'user_id' => $otherUser->id])
            ->assertCreated()
            ->assertJson(['message' => 'Kategori berhasil ditambahkan', 'data' => $category]);

        $this->assertDatabaseHas('categories', [...$category, 'user_id' => $user->id]);
        $this->assertDatabaseCount('categories', 1);
    }

    public function test_store_returns_422_when_payload_is_empty(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/categories')
            ->assertUnprocessable()
            ->assertExactJson([
                'message' => 'Data tidak valid',
                'errors' => [
                    'name' => ['Nama kategori wajib diisi'],
                    'type' => ['Tipe wajib dipilih'],
                    'color' => ['Warna wajib diisi'],
                ],
            ]);
    }

    #[TestWith(['type', 'tabungan', 'Tipe harus income atau expense'])]
    #[TestWith(['color', 'merah', 'Warna harus berformat hex, misalnya #22C55E'])]
    #[TestWith(['color', '#22C55EFF', 'Warna harus berformat hex, misalnya #22C55E'])]
    public function test_store_returns_422_when_value_is_invalid(string $field, string $value, string $message): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/categories', [
            'name' => 'Makan', 'type' => 'expense', 'color' => '#F97316', $field => $value,
        ])->assertUnprocessable()->assertOnlyJsonValidationErrors([$field => $message]);

        $this->assertDatabaseEmpty('categories');
    }

    public function test_show_returns_own_category(): void
    {
        $category = Category::factory()->create();
        Sanctum::actingAs($category->user);

        $this->getJson("/api/categories/{$category->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $category->id);
    }

    public function test_update_changes_own_category(): void
    {
        $category = Category::factory()->create();
        Sanctum::actingAs($category->user);
        $changes = ['name' => 'Jajan', 'type' => 'expense', 'color' => '#EC4899'];

        $this->putJson("/api/categories/{$category->id}", $changes)
            ->assertOk()
            ->assertJson(['data' => $changes]);

        $this->assertDatabaseHas('categories', ['id' => $category->id, ...$changes]);
    }

    public function test_destroy_deletes_unused_category_and_returns_204(): void
    {
        $category = Category::factory()->create();
        Sanctum::actingAs($category->user);

        $this->deleteJson("/api/categories/{$category->id}")->assertNoContent();

        $this->assertModelMissing($category);
    }

    public function test_destroy_returns_422_when_category_still_has_transactions(): void
    {
        $transaction = Transaction::factory()->create();
        Sanctum::actingAs($transaction->user);

        $this->deleteJson("/api/categories/{$transaction->category_id}")
            ->assertUnprocessable()
            ->assertJsonPath('message', 'Kategori masih dipakai transaksi, jadi tidak bisa dihapus');

        $this->assertModelExists($transaction->category);
        $this->assertModelExists($transaction);
    }

    #[TestWith(['GET'])]
    #[TestWith(['PUT'])]
    #[TestWith(['DELETE'])]
    public function test_returns_403_for_category_of_another_user(string $method): void
    {
        $category = Category::factory()->create(['name' => 'Rahasia']);
        Sanctum::actingAs(User::factory()->create());

        $this->json($method, "/api/categories/{$category->id}")
            ->assertForbidden()
            ->assertExactJson(['message' => 'Kamu tidak punya akses ke data ini']);

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Rahasia']);
    }

    public function test_returns_404_when_category_does_not_exist(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->getJson('/api/categories/999')
            ->assertNotFound()
            ->assertExactJson(['message' => 'Data tidak ditemukan']);
    }

    #[TestWith(['GET', '/api/categories'])]
    #[TestWith(['POST', '/api/categories'])]
    #[TestWith(['GET', '/api/categories/1'])]
    #[TestWith(['PUT', '/api/categories/1'])]
    #[TestWith(['DELETE', '/api/categories/1'])]
    public function test_returns_401_without_login(string $method, string $uri): void
    {
        $this->json($method, $uri)->assertUnauthorized();
    }
}
