<?php

namespace App\Services;

use App\Models\InventoryContext;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class InventoryContextManager
{
    public const SESSION_KEY = 'active_inventory_context_id';

    public function active(): ?InventoryContext
    {
        $id = $this->activeId();

        if ($id === null) {
            return null;
        }

        return InventoryContext::query()->active()->find($id);
    }

    public function activeId(): ?int
    {
        $sessionId = session(self::SESSION_KEY);

        if (is_numeric($sessionId)) {
            $id = (int) $sessionId;

            if (InventoryContext::query()->active()->whereKey($id)->exists()) {
                return $id;
            }
        }

        $user = Auth::user();

        if ($user?->active_inventory_context_id) {
            $id = (int) $user->active_inventory_context_id;

            if (InventoryContext::query()->active()->whereKey($id)->exists()) {
                return $id;
            }
        }

        return $this->default()?->id;
    }

    public function default(): ?InventoryContext
    {
        $slug = config('amigochef.default_inventory_context_slug');

        if ($slug) {
            $bySlug = InventoryContext::query()->active()->where('slug', $slug)->first();

            if ($bySlug) {
                return $bySlug;
            }
        }

        return InventoryContext::query()
            ->active()
            ->default()
            ->orderBy('id')
            ->first()
            ?? InventoryContext::query()->active()->orderBy('id')->first();
    }

    public function ensureActiveContext(?User $user = null): InventoryContext
    {
        $user ??= Auth::user();
        $current = $this->active();

        if ($current !== null) {
            $this->persist($current, $user);

            return $current;
        }

        $fallback = $this->default();

        if ($fallback === null) {
            throw ValidationException::withMessages([
                'inventory_context' => 'Nenhum contexto de inventário disponível.',
            ]);
        }

        $this->persist($fallback, $user);

        return $fallback;
    }

    public function switchTo(InventoryContext|int $context, ?User $user = null): InventoryContext
    {
        $user ??= Auth::user();

        $model = $context instanceof InventoryContext
            ? $context
            : InventoryContext::query()->findOrFail($context);

        if (! $model->is_active) {
            throw ValidationException::withMessages([
                'inventory_context' => 'Este contexto de inventário está inativo.',
            ]);
        }

        $this->persist($model, $user);

        return $model;
    }

    public function available(): Collection
    {
        return InventoryContext::query()
            ->active()
            ->orderBy('name')
            ->get();
    }

    protected function persist(InventoryContext $context, ?User $user): void
    {
        session([self::SESSION_KEY => $context->id]);

        if ($user !== null && (int) $user->active_inventory_context_id !== (int) $context->id) {
            $user->forceFill([
                'active_inventory_context_id' => $context->id,
            ])->save();
        }
    }
}
