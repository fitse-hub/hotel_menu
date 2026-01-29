<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('foods', function (Blueprint $table) {
            $columnsToRemove = [];
            if (Schema::hasColumn('foods', 'name_am')) {
                $columnsToRemove[] = 'name_am';
            }
            if (Schema::hasColumn('foods', 'description_am')) {
                $columnsToRemove[] = 'description_am';
            }
            if (!empty($columnsToRemove)) {
                $table->dropColumn($columnsToRemove);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('foods', function (Blueprint $table) {
            $table->string('name_am')->nullable()->after('name')->comment('Food name in Amharic');
            $table->text('description_am')->nullable()->after('description')->comment('Food description in Amharic');
        });
    }
};