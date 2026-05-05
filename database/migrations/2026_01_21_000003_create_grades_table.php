<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('murid_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('assignment_id')->constrained('assignments')->onDelete('cascade');
            $table->integer('nilai');
            $table->text('komentar')->nullable();
            $table->timestamps();
            $table->unique(['murid_id', 'assignment_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
