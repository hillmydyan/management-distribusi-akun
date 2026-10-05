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
        Schema::create('account_distributions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')->constrained('accounts')->cascadeOnDelete();
            $table->foreignId('holder_id')->nullable()->constrained('marketing_holders')->nullOnDelete();
            $table->string('username_new')->nullable();
            $table->timestamp('distributed_at')->nullable();
            $table->timestamp('taken_at')->nullable();
            $table->timestamp('returned_at')->nullable();
            $table->string('status')->default('AVAILABLE');
            $table->foreignId('account_condition_id')->nullable()->constrained('account_conditions')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('account_distributions');
    }
};
