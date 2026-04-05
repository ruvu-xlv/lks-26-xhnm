<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use function Laravel\Prompts\text;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('loan_applications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('umkm_id')->constrained()->onDelete('cascade');
            $table->decimal('amount', 15, 2);
            $table->decimal('interest_rate', 5, 2); // bunga dalam persen
            $table->integer('tenor_month'); // jangka waktu dalam bulan
            $table->text('purpose')->nullable(); // tujuan pinjaman
            $table->enum('status', ['pending', 'approved', 'rejected', 'disbursed'])->default('pending');
            $table->text('rejection_reason')->nullable(); // alasan penolakan jika status rejected
            $table->timestamp('approved_at')->nullable(); // waktu persetujuan
            $table->timestamp('rejected_at')->nullable(); // waktu penolakan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loan_aplications');
    }
};
