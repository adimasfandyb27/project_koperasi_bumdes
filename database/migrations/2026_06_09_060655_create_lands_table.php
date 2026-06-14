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
        Schema::create('lands', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_usaha_id')
                ->constrained('unit_usahas')
                ->cascadeOnDelete();

            $table->string('nama_lahan');

            $table->decimal('luas', 10, 2);

            $table->string('satuan_luas')
                ->default('Ha');

            $table->string('lokasi');

            $table->string('status');
            $table->string('gambar')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lands');
    }
};
