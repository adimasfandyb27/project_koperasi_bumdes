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
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_usaha_id')
                ->nullable()
                ->constrained('unit_usahas')
                ->nullOnDelete();

            $table->string('kode_aset')->unique();

            $table->string('nama_aset');

            $table->string('kategori');

            $table->decimal('nilai_perolehan', 15, 2);

            $table->date('tanggal_perolehan');

            $table->string('kondisi');

            $table->string('lokasi')->nullable();

            $table->string('gambar')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
