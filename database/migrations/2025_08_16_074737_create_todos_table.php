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
        Schema::create('todos', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->enum('status', ['Pending', 'On Going', 'Cancelled', 'Done'])->default('Pending');
            $table->foreignId('assigned_by')->constrained('users');
            $table->foreignId('assigned_to')->constrained('users');
            $table->timestamps();
        });

        Schema::create('todos_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('todos_id')->constrained('todos');
            $table->text('report');
            $table->enum('status', ['Pending', 'On Going', 'Cancelled', 'Done']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('todos');
        Schema::dropIfExists('todos_logs');
    }
};
