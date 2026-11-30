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
        Schema::create('surplus_offers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merchant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->enum('offer_type', ['surprise_bag', 'specific_item'])->index();
            $table->decimal('original_price', 12, 2);
            $table->decimal('discounted_price', 12, 2);
            $table->unsignedInteger('total_qty');
            $table->unsignedInteger('remaining_qty');
            $table->dateTime('pickup_start_at')->index();
            $table->dateTime('pickup_end_at')->index();
            $table->text('allergen_notes')->nullable();
            $table->enum('status', ['draft', 'active', 'sold_out', 'expired', 'paused'])->default('active')->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surplus_offers');
    }
};
