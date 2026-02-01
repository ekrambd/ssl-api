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
        Schema::create('ticket_logs', function (Blueprint $table) {
            $table->id();
            $table->string('company');
            $table->integer('user_id');
            $table->string('order_id')->unique();
            $table->text('access_token')->nullable();
            $table->text('success_token')->nullable();
            $table->string('return_url');
            $table->string('status')->default('pending');
            $table->date('date')->nullable();
            $table->string('time')->nullable();
            $table->string('timestamp')->nullable();
            $table->string('month')->nullable();
            $table->string('year')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_logs');
    }
};
