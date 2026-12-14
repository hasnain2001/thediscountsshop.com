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
        Schema::create('notifications', function (Blueprint $table) {
        $table->id();
        $table->foreignId('notifiable_id')->constrained('users')->nullable();
        $table->foreignId('user_id')->constrained('users')->nullable();
        $table->string('title');
        $table->text('body');
        $table->string('url')->nullable(); // ← Add this column
        $table->timestamp('read_at')->nullable();
        $table->string('notifiable_type')->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
