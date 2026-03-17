<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('estado_erp', function (Blueprint $table) {
            $table->id();
            $table->enum('nivel', ['Básico', 'Integrado', 'Automatizado', 'Optimizado'])->default('Básico');
            $table->timestamps();
        });

        DB::table('estado_erp')->insert([
            'nivel'      => 'Básico',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('estado_erp');
    }
};
