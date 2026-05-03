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
        // Add "failed" to the payment_status enum so it can be set from the admin UI.
        DB::statement("ALTER TABLE `orders` MODIFY `payment_status` ENUM('unpaid','paid','failed') NOT NULL DEFAULT 'unpaid';");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE `orders` MODIFY `payment_status` ENUM('unpaid','paid') NOT NULL DEFAULT 'unpaid';");
    }
};
