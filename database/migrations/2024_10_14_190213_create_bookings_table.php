<?php

use App\Models\Coworkings\Coworking;
use App\Models\Partner;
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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class)
                ->constrained()
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->date('date');
            $table->enum('status', ['Pending', 'Confirmed', 'Cancelled', 'Completed', 'No-show']);
            $table->foreignIdFor(Coworking::class)->constrained()->onDelete('cascade')->onUpdate('cascade');
            $table->foreignIdFor(Partner::class)->constrained()->onDelete('cascade')->onUpdate('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
