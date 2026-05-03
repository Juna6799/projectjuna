<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Ensure the payment_method enum allows e_wallet
        // This uses raw SQL because changing enum requires DB-level modification.
        DB::statement("ALTER TABLE `orders` MODIFY `payment_method` ENUM('bank_transfer','credit_card','COD','e_wallet') NOT NULL DEFAULT 'COD';");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE `orders` MODIFY `payment_method` ENUM('bank_transfer','credit_card','COD') NOT NULL DEFAULT 'COD';");
    }
};
