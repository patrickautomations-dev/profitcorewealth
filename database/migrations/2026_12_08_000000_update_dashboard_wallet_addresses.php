<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        $wallets = [
            [
                'coin' => 'ETH',
                'label' => 'Ethereum (ETH)',
                'network' => 'Ethereum',
                'address' => '0xf486E395eB0110224c172B934Ae21C52961335b7',
                'logo' => 'images/eth.png',
                'color' => '#627eea',
                'sort_order' => 1,
            ],
            [
                'coin' => 'USDT',
                'label' => 'Tether (USDT – TRC20)',
                'network' => 'TRON (TRC-20)',
                'address' => 'TQfwUKYVrJYhwLbJjgnYnRVVpu2TKJbqND',
                'logo' => 'images/Tron-logo.jfif',
                'color' => '#26a17b',
                'sort_order' => 2,
            ],
            [
                'coin' => 'USDT_ERC20',
                'label' => 'Tether (USDT – ERC20)',
                'network' => 'ERC-20',
                'address' => '0xf486E395eB0110224c172B934Ae21C52961335b7',
                'logo' => 'images/eth.png',
                'color' => '#26a17b',
                'sort_order' => 3,
            ],
            [
                'coin' => 'XRP',
                'label' => 'XRP (XRP)',
                'network' => 'XRP Ledger',
                'address' => 'rHT45tb3EvfiwuhNUg4WAkTjStdVxF6djw',
                'logo' => null,
                'color' => '#23292f',
                'sort_order' => 5,
            ],
            [
                'coin' => 'SOL',
                'label' => 'Solana (SOL)',
                'network' => 'Solana',
                'address' => 'GMHuqMM9ibgZ6YcqTA8a8SHY9xqeL5seYC6d6dYkVDu9',
                'logo' => 'images/solana-image.jfif',
                'color' => '#9945ff',
                'sort_order' => 4,
            ],
        ];

        foreach ($wallets as $wallet) {
            $existing = DB::table('wallet_addresses')
                ->where('coin', $wallet['coin'])
                ->exists();

            $values = $wallet + [
                'is_active' => true,
                'updated_at' => $now,
            ];

            if (! $existing) {
                $values['created_at'] = $now;
            }

            DB::table('wallet_addresses')->updateOrInsert(
                ['coin' => $wallet['coin']],
                $values
            );
        }
    }

    public function down(): void
    {
        DB::table('wallet_addresses')->whereIn('coin', ['ETH', 'XRP'])->delete();
    }
};
