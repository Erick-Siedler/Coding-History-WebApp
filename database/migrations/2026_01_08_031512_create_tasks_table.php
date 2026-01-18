<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');

            $table->string('name');
            $table->enum('status', ['open', 'in_progress', 'done', 'canceled']);
            $table->unsignedInteger('action_number');

            $table->text('description')->nullable();
            $table->string('category')->nullable();
            $table->string('program')->nullable();
            $table->string('requester')->nullable();
            $table->string('version')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
