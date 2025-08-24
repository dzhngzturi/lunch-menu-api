<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('dishes', function (Blueprint $table) {
            // enum с 3 възможности + default
            $table->enum('menu_type', ['regular', 'lunch', 'both'])
                  ->default('regular')
                  ->after('category_id'); // смени позицията ако желаеш
        });
    }

    public function down(): void
    {
        Schema::table('dishes', function (Blueprint $table) {
            $table->dropColumn('menu_type');
        });
    }
};

