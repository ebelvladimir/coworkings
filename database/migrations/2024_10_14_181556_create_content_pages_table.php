<?php

use App\Models\User;
use \App\Models\ContentPageCategory;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('content_pages');
        Schema::create('content_pages', function (Blueprint $table) {
            $table->id();
            $table->text('title');
            $table->text('content');
            $table->text('description')->nullable();
            $table->text('keywords')->nullable();
            $table->string('route')->nullable();
            $table->foreignIdFor(User::class, 'author_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->onDelete('cascade');
            $table->foreignIdFor(ContentPageCategory::class)
                ->nullable()
                ->constrained()
                ->onDelete('set null')
                ->onUpdate('cascade');
            $table->timestamps();
        });
        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('content_pages');
    }
};
