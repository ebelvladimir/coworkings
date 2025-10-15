<?php

use App\Models\Orders\Booking;
use App\Models\Payments\Transaction;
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
        Schema::create('receipts', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Booking::class)->nullable()->constrained()->onDelete('set null')->onUpdate('cascade');
            $table->foreignIdFor(Transaction::class)->nullable()->constrained()->onDelete('set null')->onUpdate('cascade');
            $table->json('receipt_json')->nullable();
            $table->string('receipt_url')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receipts');
    }
};
