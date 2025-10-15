<?php

use App\Models\Coworkings\Coworking;
use App\Models\Partner;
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
        Schema::create('promotions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('rules')->nullable();
            $table->text('main_call_to_action')->nullable();
            $table->boolean('show_on_main_page')->default(0);
            $table->text('short_description')->nullable();
            $table->decimal('discount_percentage', 5, 2);
            $table->decimal('discount_amount', 10, 2);
            $table->decimal('min_order_amount', 10, 2);
            $table->boolean('first_order_only')->default(0);
            $table->decimal('max_order_amount', 10, 2);
            $table->integer('min_minutes')->nullable();
            $table->integer('max_minutes')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->foreignIdFor(Coworking::class)->nullable()->constrained()->onDelete('set null')->onUpdate('cascade');
            $table->foreignIdFor(Partner::class)->constrained()->onDelete('cascade')->onUpdate('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promotions');
    }
};
