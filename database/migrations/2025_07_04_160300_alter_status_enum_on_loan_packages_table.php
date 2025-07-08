<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Add 'requested' to the enum
        DB::statement("ALTER TABLE loan_packages MODIFY COLUMN status ENUM('available', 'active', 'requested') DEFAULT 'available'");
    }

    public function down(): void
    {
        // Revert back to the old enum values
        DB::statement("ALTER TABLE loan_packages MODIFY COLUMN status ENUM('available', 'active') DEFAULT 'available'");
    }
};
