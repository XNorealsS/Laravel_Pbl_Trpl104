<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('t_produk', 'stok') && !Schema::hasColumn('t_produk', 'maks_pesanan')) {
            Schema::table('t_produk', function (Blueprint $table) {
                $table->renameColumn('stok', 'maks_pesanan');
            });
        } elseif (!Schema::hasColumn('t_produk', 'maks_pesanan')) {
            Schema::table('t_produk', function (Blueprint $table) {
                $table->unsignedInteger('maks_pesanan')->nullable()->after('harga');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('t_produk', 'maks_pesanan') && !Schema::hasColumn('t_produk', 'stok')) {
            Schema::table('t_produk', function (Blueprint $table) {
                $table->renameColumn('maks_pesanan', 'stok');
            });
        }
    }
};
