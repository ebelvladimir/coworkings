<?php

use App\Models\Coworkings\Coworking;
use App\Models\Coworkings\CoworkingProperty;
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
        Schema::create('coworking_property_values', function (Blueprint $table) {
            $table->id();
            $table->string('key');
            $table->foreign('key')->references('key')->on('coworking_properties')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignIdFor(CoworkingProperty::class)->constrained()->onDelete('cascade')->onUpdate('cascade');
            $table->foreignIdFor(Coworking::class)->constrained()->onDelete('cascade')->onUpdate('cascade');
            $table->text('value');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coworking_property_values');
    }
};
