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
        Schema::create('webhook_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sub_user_id')->nullable()->constrained('subusers')->onDelete('set null');
            $table->string('webhook_type', 50)->default('payment');
            $table->string('idempotency_key')->nullable()->unique()->index('idempotency_key_index');
            $table->json('payload');
            $table->string('signature')->nullable();
            $table->enum('status', ['received', 'verified', 'processed', 'failed'])->default('received')->index('status_index');
            $table->text('error_message')->nullable();
            $table->decimal('amount', 10, 2)->nullable();
            $table->decimal('traffic', 15, 2)->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('webhook_logs');
    }
};
