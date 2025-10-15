<?php

use App\Models\Orders\Booking;
use App\Models\Payments\PaymentMethod;
use App\Models\User;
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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class)->constrained()->onDelete('cascade')->onUpdate('cascade');
            $table->foreignIdFor(Booking::class)->nullable()->constrained()->onDelete('set null')->onUpdate('cascade');
            $table->foreignIdFor(PaymentMethod::class)->nullable()->constrained()->onDelete('set null')->onUpdate('cascade');
            $table->decimal('amount', 10, 2);
            $table->enum('type', ['payment', 'refund']);
            $table->unsignedBigInteger('payment_id')->nullable();
            $table->string('external_id')->nullable();
            $table->enum('status', ['Pending', 'Completed', 'Failed', 'Refunded', 'Cancelled']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
