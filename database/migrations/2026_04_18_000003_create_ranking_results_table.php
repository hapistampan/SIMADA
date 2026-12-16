<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ranking_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Siswa
            $table->float('final_score');
            $table->integer('rank');
            $table->string('batch_id');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ranking_results');
    }
};
