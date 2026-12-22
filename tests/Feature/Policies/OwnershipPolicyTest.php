<?php

namespace Tests\Feature\Policies;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class OwnershipPolicyTest extends TestCase
{
    use RefreshDatabase;

    #[TestWith(['view'])]
    #[TestWith(['update'])]
    #[TestWith(['delete'])]
    public function test_only_the_owner_can_access_a_category_and_transaction(string $ability): void
    {
        $transaction = Transaction::factory()->create();
        $owner = $transaction->user;
        $otherUser = User::factory()->create();

        $this->assertTrue($owner->can($ability, $transaction));
        $this->assertTrue($owner->can($ability, $transaction->category));
        $this->assertFalse($otherUser->can($ability, $transaction));
        $this->assertFalse($otherUser->can($ability, $transaction->category));
    }
}
