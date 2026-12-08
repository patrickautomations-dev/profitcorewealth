<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();
        $address = '0xf486E395eB0110224c172B934Ae21C52961335b7';

        // ETH itself uses the same address (the wallet is an ETH wallet).
        DB::table('wallet_addresses')
            ->where('coin', 'ETH')
            ->update([
                'label' => 'Ethereum (ETH)',
                'network' => 'Ethereum',
                'address' => $address,
                'logo' => 'images/eth.png',
                'color' => '#627eea',
                'updated_at' => $now,
            ]);

        // USDT ERC-20 shares that same ETH wallet/address.
        $exists = DB::table('wallet_addresses')->where('coin', 'USDT_ERC20')->exists();

        $values = [
            'label' => 'Tether (USDT – ERC20)',
            'network' => 'ERC-20',
            'address' => $address,
            'logo' => 'images/eth.png',
            'color' => '#26a17b',
            'is_active' => true,
            'sort_order' => 3,
            'updated_at' => $now,
        ];

        if (! $exists) {
            $values['created_at'] = $now;
        }

        DB::table('wallet_addresses')->updateOrInsert(['coin' => 'USDT_ERC20'], $values);
    }

    public function down(): void
    {
        DB::table('wallet_addresses')
            ->where('coin', 'USDT_ERC20')
            ->update(['address' => '0xAEDda9D240fB28f0C12a968EE0e5c9a0b4AaA3B4']);
    }
};
