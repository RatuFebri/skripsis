<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('skripsis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('users')->onDelete('cascade');
            $table->string('judul');
            $table->text('abstrak')->nullable();
            $table->string('file_skripsi'); // PDF
            $table->year('tahun');
            $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->text('catatan')->nullable(); // catatan dari koordinator ketika reject
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('skripsis');
    }
};
