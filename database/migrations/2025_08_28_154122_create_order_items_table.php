<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();

            // връзки
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('dish_id')->constrained()->onDelete('cascade');

            // данни за реда
            $table->integer('qty')->default(1);
            $table->integer('price_cents')->default(0);

            // кухненска станция и статус
            $table->string('station')->default('kitchen'); // kitchen | bar
            $table->string('status')->default('new');      // new | in_progress | ready | done | cancel

            // бележка към реда
            $table->text('note')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }

};
