<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('table_no')->nullable();       // № маса / takeout / delivery
            $table->string('customer_name')->nullable();
            $table->string('phone')->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', ['new','in_progress','ready','done','cancel'])->default('new');
            $table->unsignedInteger('total_cents')->default(0); // snapshot total
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('orders'); }
};

