<?php

namespace App\Models;

use App\Enums\MembershipRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_boss',
        'active_tenant_id',
        'active_inventory_context_id',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_boss' => 'boolean',
        ];
    }

    public function activeInventoryContext(): BelongsTo
    {
        return $this->belongsTo(InventoryContext::class, 'active_inventory_context_id');
    }

    public function activeTenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'active_tenant_id');
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(TenantMembership::class);
    }

    public function tenants(): BelongsToMany
    {
        return $this->belongsToMany(Tenant::class, 'tenant_memberships')
            ->withPivot(['role', 'position_id', 'is_active'])
            ->withTimestamps();
    }

    public function isBoss(): bool
    {
        return (bool) $this->is_boss;
    }

    public function membershipFor(?Tenant $tenant): ?TenantMembership
    {
        if ($tenant === null) {
            return null;
        }

        return $this->memberships()
            ->where('tenant_id', $tenant->id)
            ->where('is_active', true)
            ->with('position.rules')
            ->first();
    }

    public function isOwnerOf(?Tenant $tenant): bool
    {
        $membership = $this->membershipFor($tenant);

        return $membership?->role === MembershipRole::Owner;
    }

    public function isMemberOf(?Tenant $tenant): bool
    {
        return $this->membershipFor($tenant) !== null;
    }
}
