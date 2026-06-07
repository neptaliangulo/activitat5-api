<?php
// ============================================================
//  database/migrations/2024_01_01_000000_create_favourites_table.php
//
//  Ejecutar con:  php artisan migrate
// ============================================================

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('favourites', function (Blueprint $table) {
            $table->id();
            // unique() previene duplicados a nivel de base de datos
            $table->unsignedInteger('post_id')->unique();
            $table->string('title');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('favourites');
    }
};
