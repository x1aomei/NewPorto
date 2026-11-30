<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * The portfolio columns are defined in their create-table migrations.
     * Keep this migration as a no-op for databases where it is already recorded.
     */
    public function up(): void {}

    /**
     * The schema is owned by the create-table migrations.
     */
    public function down(): void {}
};
