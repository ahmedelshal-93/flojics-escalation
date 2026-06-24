<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('escalations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained()->onDelete('cascade');
            $table->foreignId('escalated_by')->constrained('users')->onDelete('cascade');
            $table->timestamp('escalated_at')->useCurrent();
            $table->string('channel', 50);
            $table->enum('status', ['pending', 'success', 'failed'])->default('pending');
            $table->tinyInteger('attempts')->default(0);
            $table->timestamp('last_attempt_at')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamps();

            $table->index('ticket_id');
            $table->index('status');
            $table->index(['ticket_id', 'channel']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('escalations');
    }
};