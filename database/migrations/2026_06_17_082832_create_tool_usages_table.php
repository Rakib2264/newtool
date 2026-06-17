<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tool_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tool_id')->constrained()->onDelete('cascade');
            $table->string('ip_hash')->nullable();
            $table->string('session_id')->nullable();
            $table->date('used_on')->nullable();
            $table->timestamps();

            $table->index(['tool_id', 'used_on']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tool_usages');
    }
};