<?php

use App\Models\Coworkings\AdditionalService;
use App\Models\Coworkings\Coworking;
use App\Models\Orders\Booking;
use App\Models\Timeslot;
use App\Models\Workspaces\Workspace;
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
        Schema::create('booking_items', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Booking::class)->constrained()->onDelete('cascade')->onUpdate('cascade');
            $table->foreignIdFor(Timeslot::class)->nullable()->constrained()->onDelete('cascade')->onUpdate('cascade');
            $table->foreignIdFor(AdditionalService::class)->nullable()->constrained()->onDelete('cascade')->onUpdate('cascade');
            $table->date('booking_date')->nullable();
            $table->foreignIdFor(Workspace::class)->constrained()->onDelete('cascade')->onUpdate('cascade');
            $table->foreignIdFor(Coworking::class)->constrained()->onDelete('cascade')->onUpdate('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_items');
    }
};
