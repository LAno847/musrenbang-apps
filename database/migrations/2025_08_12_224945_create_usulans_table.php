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
        Schema::create('usulans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('kecamatan_id')->constrained();
            $table->foreignId('kelurahan_id')->constrained();
            $table->string('judul');
            $table->string('fullname');
            $table->string('phone');
            $table->string('rt');
            $table->string('rw');
            $table->text('description');
            $table->enum(
                'status',
                [
                    'Diajukan',
                    'Disetujui Desa / Kelurahan',
                    'Disetujui Kecamatan',
                    'Disetujui Kota',
                    'Ditolak'
                ]
            )->default('Diajukan');
            $table->enum('type', ['Infrastruktur', 'Pemberdayaan']);
            $table->string('file')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usulans');
    }
};
