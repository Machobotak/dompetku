<?php

namespace Tests\Feature;

use App\Models\User;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class NavigationLayoutTest extends TestCase
{
    /**
     * A byte order mark in a Blade file renders as an empty line above the navbar.
     */
    #[DataProvider('pagesWithNavigation')]
    public function test_pages_do_not_render_a_byte_order_mark(string $routeName): void
    {
        $this->actingAs(User::factory()->make())
            ->get(route($routeName))
            ->assertOk()
            ->assertDontSee("\u{FEFF}", false);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function pagesWithNavigation(): array
    {
        return [
            'dashboard' => ['dashboard'],
            'transactions' => ['transactions.index'],
            'categories' => ['categories.index'],
        ];
    }
}
