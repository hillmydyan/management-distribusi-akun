<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('accounts', function (Blueprint $table) {
            $table->string('account_source')->default('NEW')->after('account_status');
        });

        Schema::create('account_transfer_batches', function (Blueprint $table) {
            $table->id();
            $table->string('batch_number')->unique();
            $table->date('batch_date');
            $table->foreignId('category_id')->nullable()->constrained('account_categories')->nullOnDelete();
            $table->foreignId('region_id')->nullable()->constrained('regions')->nullOnDelete();
            $table->foreignId('pic_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status')->default('SENT');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });

        Schema::create('account_transfer_batch_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->constrained('account_transfer_batches')->cascadeOnDelete();
            $table->foreignId('account_id')->constrained('accounts')->cascadeOnDelete();
            $table->string('status')->default('SENT');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('account_transfer_batch_items');
        Schema::dropIfExists('account_transfer_batches');
        Schema::table('accounts', function (Blueprint $table) {
            $table->dropColumn('account_source');
        });
    }
};
