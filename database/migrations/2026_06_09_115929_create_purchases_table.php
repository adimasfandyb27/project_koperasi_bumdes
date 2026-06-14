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
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            // kode transaksi
            $table->string('kode_pembelian')->unique();

            // tanggal transaksi
            $table->date('tanggal');

            // relasi supplier
            $table->foreignId('supplier_id')
                ->constrained('suppliers')
                ->cascadeOnDelete();

            // user yang input
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // optional kalau kamu pakai unit usaha
            $table->foreignId('unit_usaha_id')
                ->nullable()
                ->constrained('unit_usahas')
                ->nullOnDelete();

            // total transaksi
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('diskon', 15, 2)->default(0);
            $table->decimal('grand_total', 15, 2)->default(0);

            // status transaksi
            $table->enum('status', ['draft', 'received', 'cancel'])
                ->default('draft');

            // keterangan tambahan
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchases');
    }
};
