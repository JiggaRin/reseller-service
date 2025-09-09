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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sub_user_id')->constrained('subusers')->onDelete('cascade');
            $table->string('api_payment_id')->nullable()->unique()->index('api_payment_id_index');
            $table->decimal('amount', 10, 2)->nullable();
            $table->decimal('traffic', 15, 2)->nullable();
            $table->string('currency', 3)->default('USD');
            $table->enum('status', ['pending', 'succeeded', 'failed', 'refunded'])->default('pending')->index('status_index');
            $table->string('idempotency_key')->nullable()->unique()->index('idempotency_key_index');
            $table->bigInteger('usage_count')->nullable();
            $table->string('country_code', 2);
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
        Schema::dropIfExists('payments');
    }
};
