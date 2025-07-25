<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update the enum to include new options
        DB::statement("ALTER TABLE leads MODIFY lead_type ENUM('Buyer', 'Seller', 'Buyer/Seller', 'Rental (Tenant)', 'Rental (Listing)') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to original enum values
        DB::statement("ALTER TABLE leads MODIFY lead_type ENUM('Buyer', 'Seller', 'Buyer/Seller') NOT NULL");
    }
};
