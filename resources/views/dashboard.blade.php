<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="font-display text-2xl font-semibold tracking-tight text-ac-ink">Dashboard</h1>
            <p class="mt-1 text-sm ac-muted">Phase 0.5 — tenancy, papéis e preços por chef.</p>
        </div>
    </x-slot>

    <div class="grid gap-4 lg:grid-cols-3">
        <section class="ac-panel p-5 lg:col-span-2">
            <h2 class="font-display text-lg font-semibold">Bem-vindo ao AmigoChef OS</h2>
            <p class="mt-2 text-sm leading-relaxed ac-muted">
                Multi-tenant com Boss, Owner, colaboradores (posições = regras) e fornecedores.
                Preços de fornecedor variam por chef/tenant. Items e Stock ficam para a Phase 1.
            </p>
            <dl class="mt-5 grid gap-3 sm:grid-cols-2">
                <div class="rounded-md border border-ac-border bg-ac-surface p-3">
                    <dt class="text-xs font-semibold uppercase tracking-wide ac-muted">Tenant ativo</dt>
                    <dd class="mt-1 text-sm font-semibold">{{ current_tenant()?->name ?? '—' }}</dd>
                </div>
                <div class="rounded-md border border-ac-border bg-ac-surface p-3">
                    <dt class="text-xs font-semibold uppercase tracking-wide ac-muted">Contexto ativo</dt>
                    <dd class="mt-1 text-sm font-semibold">{{ inventory_context()?->name ?? '—' }}</dd>
                </div>
                <div class="rounded-md border border-ac-border bg-ac-surface p-3">
                    <dt class="text-xs font-semibold uppercase tracking-wide ac-muted">Locale / moeda</dt>
                    <dd class="mt-1 text-sm font-semibold">pt-PT · {{ config('amigochef.currency') }} · {{ config('amigochef.date_format') }}</dd>
                </div>
                <div class="rounded-md border border-ac-border bg-ac-surface p-3">
                    <dt class="text-xs font-semibold uppercase tracking-wide ac-muted">Papel</dt>
                    <dd class="mt-1 text-sm font-semibold">
                        @if (auth()->user()->isBoss())
                            Boss
                        @elseif (current_tenant() && auth()->user()->isOwnerOf(current_tenant()))
                            Owner
                        @else
                            Colaborador
                        @endif
                    </dd>
                </div>
            </dl>
        </section>

        <section class="ac-panel p-5">
            <h2 class="font-display text-lg font-semibold">Roadmap</h2>
            <ol class="mt-3 space-y-2 text-sm ac-muted">
                <li>Phase 0 — Fundação</li>
                <li><span class="font-semibold text-ac-accent">Phase 0.5</span> — Tenancy & papéis (atual)</li>
                <li>Phase 1 — Items + Stock</li>
                <li>Phase 2+ — Receitas, pedidos, produção…</li>
            </ol>
        </section>
    </div>
</x-app-layout>
