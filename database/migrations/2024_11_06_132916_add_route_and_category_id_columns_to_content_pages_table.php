<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\ContentPageCategory;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('content_pages', 'content_page_category_id')) {
            Schema::table('content_pages', function (Blueprint $table) {
                $table->integer('content_page_category_id')->nullable();
            });
        }

        if (!Schema::hasColumn('content_pages', 'route')) {
            Schema::table('content_pages', function (Blueprint $table) {
                $table->string('route')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('content_pages', function (Blueprint $table) {
            //
        });
    }
};
