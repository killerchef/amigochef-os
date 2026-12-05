<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->unsignedTinyInteger('max_employees')->default(1);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('type', 32);
            $table->foreignId('plan_id')->nullable()->constrained('plans')->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['type', 'is_active']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_boss')->default(false)->after('password');
            $table->foreignId('active_tenant_id')
                ->nullable()
                ->after('is_boss')
                ->constrained('tenants')
                ->nullOnDelete();
        });

        Schema::create('rules', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('module', 64)->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('positions', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('position_rule', function (Blueprint $table) {
            $table->id();
            $table->foreignId('position_id')->constrained('positions')->cascadeOnDelete();
            $table->foreignId('rule_id')->constrained('rules')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['position_id', 'rule_id']);
        });

        Schema::create('tenant_memberships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('role', 32);
            $table->foreignId('position_id')->nullable()->constrained('positions')->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['tenant_id', 'user_id']);
            $table->index(['tenant_id', 'role', 'is_active']);
        });

        Schema::create('supplier_tenant_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->foreignId('chef_tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['supplier_tenant_id', 'chef_tenant_id'], 'supplier_chef_link_unique');
        });

        Schema::create('supplier_item_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->foreignId('chef_tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->string('item_key');
            $table->string('item_label');
            $table->string('unit', 32)->default('kg');
            $table->decimal('price', 12, 4);
            $table->string('currency', 3)->default('EUR');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(
                ['supplier_tenant_id', 'chef_tenant_id', 'item_key'],
                'supplier_chef_item_price_unique'
            );
            $table->index(['chef_tenant_id', 'item_key']);
        });

        Schema::table('inventory_contexts', function (Blueprint $table) {
            $table->dropUnique(['slug']);

            $table->foreignId('tenant_id')
                ->nullable()
                ->after('id')
                ->constrained('tenants')
                ->cascadeOnDelete();

            $table->unique(['tenant_id', 'slug']);
            $table->index(['tenant_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::table('inventory_contexts', function (Blueprint $table) {
            $table->dropUnique(['tenant_id', 'slug']);
            $table->dropIndex(['tenant_id', 'is_active']);
            $table->dropConstrainedForeignId('tenant_id');
            $table->unique('slug');
        });

        Schema::dropIfExists('supplier_item_prices');
        Schema::dropIfExists('supplier_tenant_links');
        Schema::dropIfExists('tenant_memberships');
        Schema::dropIfExists('position_rule');
        Schema::dropIfExists('positions');
        Schema::dropIfExists('rules');

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('active_tenant_id');
            $table->dropColumn('is_boss');
        });

        Schema::dropIfExists('tenants');
        Schema::dropIfExists('plans');
    }
};
