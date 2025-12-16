<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('koordinators', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('prodi_id')->constrained('prodis')->onDelete('cascade');
            $table->string('phone')->nullable();
            $table->timestamps();

            // Satu prodi hanya punya satu koordinator
            $table->unique('prodi_id');

            // Opsional: user_id unique agar satu user tidak menjadi koordinator beberapa prodi
            $table->unique('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('koordinators');
    }
};
