<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->string('unit', 20)->default('kg')->after('stock');
        });

        if (Schema::hasTable('products')) {
            DB::table('products')
                ->whereIn('slug', ['stroberi-ciwidey', 'kiwi-zespri', 'durian-monthong', 'leci-merah'])
                ->update(['unit' => 'pack']);

            DB::table('products')
                ->whereIn('slug', ['semangka-tanpa-biji', 'melon-golden'])
                ->update(['unit' => 'buah']);

            DB::table('products')
                ->whereIn('slug', ['pisang-cavendish'])
                ->update(['unit' => 'sisir']);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->dropColumn('unit');
        });
    }
};
