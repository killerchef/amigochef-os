<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="font-display text-2xl font-semibold tracking-tight text-ac-ink">Tenants</h1>
                <p class="mt-1 text-sm ac-muted">Boss — organizações chef e fornecedor.</p>
            </div>
            <a href="{{ route('boss.tenants.create') }}" class="ac-btn ac-btn-primary">Novo tenant</a>
        </div>
    </x-slot>

    <div class="ac-panel overflow-hidden">
        <table class="min-w-full text-sm">
            <thead class="border-b border-ac-border bg-ac-surface text-left text-xs uppercase tracking-wide ac-muted">
                <tr>
                    <th class="px-4 py-3">Nome</th>
                    <th class="px-4 py-3">Tipo</th>
                    <th class="px-4 py-3">Plano</th>
                    <th class="px-4 py-3">Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tenants as $tenant)
                    <tr class="border-b border-ac-border/70">
                        <td class="px-4 py-3 font-semibold">{{ $tenant->name }}</td>
                        <td class="px-4 py-3">{{ $tenant->type->label() }}</td>
                        <td class="px-4 py-3">{{ $tenant->plan?->name ?? '—' }}</td>
                        <td class="px-4 py-3">{{ $tenant->is_active ? 'Ativo' : 'Inativo' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
