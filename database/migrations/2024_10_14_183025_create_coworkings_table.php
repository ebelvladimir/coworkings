<?php

use App\Models\City;
use App\Models\MetroStation;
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
        Schema::create('coworkings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('address');
            $table->text('description')->nullable();
            $table->bigInteger('partner_id')->nullable();
            $table->foreignIdFor(City::class)->constrained()->onDelete('cascade')->onUpdate('cascade');
            $table->foreignIdFor(MetroStation::class)->nullable()->constrained()->nullOnDelete()->onUpdate('cascade');
            $table->json('coordinates')->nullable();
            $table->boolean('is_available')->default(1);
            $table->datetime('verified_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coworkings');
    }
};
