<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="font-display text-2xl font-semibold tracking-tight text-ac-ink">Dashboard</h1>
            <p class="mt-1 text-sm ac-muted">Fundação Phase 0 — módulos de domínio chegam nas fases seguintes.</p>
        </div>
    </x-slot>

    <div class="grid gap-4 lg:grid-cols-3">
        <section class="ac-panel p-5 lg:col-span-2">
            <h2 class="font-display text-lg font-semibold">Bem-vindo ao AmigoChef OS</h2>
            <p class="mt-2 text-sm leading-relaxed ac-muted">
                Esta versão estabelece autenticação, layout, design system e a arquitetura de
                <strong class="font-semibold text-ac-ink">Contexto de Inventário</strong>.
                Items, Receitas, Stock e restantes módulos estão marcados como «em breve».
            </p>
            <dl class="mt-5 grid gap-3 sm:grid-cols-2">
                <div class="rounded-md border border-ac-border bg-ac-surface p-3">
                    <dt class="text-xs font-semibold uppercase tracking-wide ac-muted">Contexto ativo</dt>
                    <dd class="mt-1 text-sm font-semibold">{{ inventory_context()?->name ?? '—' }}</dd>
                </div>
                <div class="rounded-md border border-ac-border bg-ac-surface p-3">
                    <dt class="text-xs font-semibold uppercase tracking-wide ac-muted">Locale / moeda</dt>
                    <dd class="mt-1 text-sm font-semibold">pt-PT · {{ config('amigochef.currency') }} · {{ config('amigochef.date_format') }}</dd>
                </div>
            </dl>
        </section>

        <section class="ac-panel p-5">
            <h2 class="font-display text-lg font-semibold">Roadmap</h2>
            <ol class="mt-3 space-y-2 text-sm ac-muted">
                <li><span class="font-semibold text-ac-accent">Phase 0</span> — Fundação (atual)</li>
                <li>Phase 1 — Items + Stock</li>
                <li>Phase 2 — Receitas / BOM</li>
                <li>Phase 3+ — Pedidos, produção, compras…</li>
            </ol>
        </section>
    </div>
</x-app-layout>
