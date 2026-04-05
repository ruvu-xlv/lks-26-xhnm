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
        Schema::create('payment_schedules', function (Blueprint $table) {
            $table->ulid('id', 36)->primary();
            $table->foreignUuid('loan_application_id')->constrained('loan_applications')->onDelete('cascade');
            $table->date('due_date');
            $table->decimal('amount', 15, 2);
            $table->decimal('principal', 15, 2); // Pokok pinjaman yang dibayar per bulan
            $table->decimal('interest', 15, 2); // Bunga yang dibayar per bulan
            $table->boolean('is_paid')->default(false);
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_schedules');
    }
};
