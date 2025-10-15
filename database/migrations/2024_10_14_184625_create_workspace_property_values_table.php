<?php

use App\Models\Workspaces\Workspace;
use App\Models\Workspaces\WorkspaceProperty;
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
        Schema::create('workspace_property_values', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(WorkspaceProperty::class, 'property_id')->constrained('workspace_properties')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignIdFor(Workspace::class)->constrained()->onDelete('cascade')->onUpdate('cascade');
            $table->text('value');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workspace_property_values');
    }
};
