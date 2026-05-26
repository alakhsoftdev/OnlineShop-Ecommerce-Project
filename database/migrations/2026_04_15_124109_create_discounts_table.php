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
        Schema::create('discounts', function (Blueprint $table) {
            $table->id();
            $table->string('code');
            $table->string('name');
            $table->integer('max_uses')->nullable();
            $table->integer('max_uses_users')->nullable();
            $table->string('type_of_discount');
            $table->decimal('discount',10,2);
            $table->decimal('min_amount',10,2);
            $table->integer('status')->default('1');
            $table->text('description')->nullable();
            $table->timestamp('start_at');
            $table->timestamp('expire_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('discounts');
    }
};
