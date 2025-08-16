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
        Schema::create('departments', function(Blueprint $table) {
            $table->id();
            $table->string('dept_name');
            $table->enum('status', ['Active', 'Inactive']);
            $table->timestamps();
        });

        Schema::table('users', function(Blueprint $table) {
            $table->foreignId('dept_id')->nullable()->constrained('departments')->onDelete('set null');
        });

        Schema::table('departments', function(Blueprint $table) {
            $table->foreignId('dept_head')->nullable()->constrained('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};
