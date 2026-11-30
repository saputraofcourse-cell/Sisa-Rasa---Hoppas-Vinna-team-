<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('categories')->where('slug', 'roti-pastry')->orWhere('name', 'Roti & Pastry')->update(['name' => 'Roti & Pastri']);
        DB::table('categories')->where('slug', 'minuman-kopi')->orWhere('name', 'Minuman & Kopi')->update(['name' => 'Minuman']);
        DB::table('categories')->where('slug', 'camilan')->orWhere('name', 'Camilan & Kudapan')->update(['name' => 'Camilan']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('categories')->where('slug', 'roti-pastry')->update(['name' => 'Roti & Pastry']);
        DB::table('categories')->where('slug', 'minuman-kopi')->update(['name' => 'Minuman & Kopi']);
        DB::table('categories')->where('slug', 'camilan')->update(['name' => 'Camilan & Kudapan']);
    }
};
