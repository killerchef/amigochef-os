<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_contexts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('type', 32);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_default')->default(false);
            $table->timestamps();

            $table->index(['type', 'is_active']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('active_inventory_context_id')
                ->nullable()
                ->after('remember_token')
                ->constrained('inventory_contexts')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('active_inventory_context_id');
        });

        Schema::dropIfExists('inventory_contexts');
    }
};
