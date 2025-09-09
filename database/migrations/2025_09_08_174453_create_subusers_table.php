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
        Schema::create('subusers', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('api_subuser_id')->unsigned()->unique()->index('api_subuser_id_index');
            $table->string('label')->nullable()->index('label_index');
            $table->decimal('balance', 10, 2)->default(0.00);
            $table->integer('threads')->default(0);
            $table->integer('sticky_start')->nullable();
            $table->integer('sticky_end')->nullable();
            $table->json('default_pool_parameters')->nullable();
            $table->json('blocked_hosts')->nullable();
            $table->json('supported_protocols')->nullable();
            $table->enum('status', ['active', 'inactive', 'suspended'])->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subusers');
    }
};
