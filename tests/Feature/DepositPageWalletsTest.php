<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WalletAddress;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DepositPageWalletsTest extends TestCase
{
    use RefreshDatabase;

    private function wallet(array $attrs = []): WalletAddress
    {
        return WalletAddress::create(array_merge([
            'coin' => 'TEST',
            'label' => 'Test Coin',
            'network' => 'Test Network',
            'address' => 'test-address',
            'is_active' => true,
            'sort_order' => 0,
        ], $attrs));
    }

    public function test_deposit_page_lists_every_active_wallet_when_coins_are_duplicated(): void
    {
        $user = User::factory()->create();

        $first = $this->wallet(['coin' => 'USDT', 'address' => 'addr-one']);
        $second = $this->wallet(['coin' => 'USDT', 'address' => 'addr-two']);
        $third = $this->wallet(['coin' => 'XRP', 'address' => 'addr-three']);
        $this->wallet(['coin' => 'HIDDEN', 'address' => 'addr-hidden', 'is_active' => false]);

        $html = $this->actingAs($user)->get(route('deposit'))->assertOk()->getContent();

        // Every active address must be present, even when two rows share a coin.
        $this->assertStringContainsString('addr-one', $html);
        $this->assertStringContainsString('addr-two', $html);
        $this->assertStringContainsString('addr-three', $html);

        // Inactive wallets stay hidden.
        $this->assertStringNotContainsString('addr-hidden', $html);

        // Each tile is keyed by its own row so the UI can select it independently.
        $this->assertStringContainsString('data-wallet="'.$first->id.'"', $html);
        $this->assertStringContainsString('data-wallet="'.$second->id.'"', $html);
        $this->assertStringContainsString('data-wallet="'.$third->id.'"', $html);
    }
}
