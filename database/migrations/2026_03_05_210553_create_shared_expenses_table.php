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
        Schema::create('shared_expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expense_id')->constrained('expenses')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('share_amount', 10, 2);
            $table->decimal('share_percentage', 5, 2)->nullable();
            $table->enum('split_type', ['amount', 'percentage'])->default('amount');
            $table->enum('status', ['pending', 'acknowledged', 'paid', 'rejected'])->default('pending');
            $table->dateTime('acknowledged_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['expense_id', 'user_id']);
            $table->index('user_id');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shared_expenses');
    }
};
