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
        Schema::table('merchants', function (Blueprint $table) {
            $table->string('province')->nullable()->after('address');
            $table->string('city')->nullable()->after('province');
            $table->string('district')->nullable()->after('city');
            $table->string('postal_code', 15)->nullable()->after('district');
            $table->text('street_address')->nullable()->after('postal_code');
            $table->string('address_detail')->nullable()->after('street_address');
            $table->string('operating_days')->nullable()->after('operating_hours');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('merchants', function (Blueprint $table) {
            $table->dropColumn([
                'province',
                'city',
                'district',
                'postal_code',
                'street_address',
                'address_detail',
                'operating_days',
            ]);
        });
    }
};
