<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="font-display text-2xl font-semibold tracking-tight text-ac-ink">Planos</h1>
            <p class="mt-1 text-sm ac-muted">Limites de lugares (dados; sem faturação).</p>
        </div>
    </x-slot>

    <div class="grid gap-4 lg:grid-cols-2">
        <div class="ac-panel overflow-hidden">
            <table class="min-w-full text-sm">
                <thead class="border-b border-ac-border bg-ac-surface text-left text-xs uppercase tracking-wide ac-muted">
                    <tr>
                        <th class="px-4 py-3">Código</th>
                        <th class="px-4 py-3">Nome</th>
                        <th class="px-4 py-3">Colaboradores</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($plans as $plan)
                        <tr class="border-b border-ac-border/70">
                            <td class="px-4 py-3 font-mono text-xs">{{ $plan->code }}</td>
                            <td class="px-4 py-3 font-semibold">{{ $plan->name }}</td>
                            <td class="px-4 py-3">{{ $plan->max_employees }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <form method="POST" action="{{ route('boss.plans.store') }}" class="ac-panel space-y-4 p-5">
            @csrf
            <h2 class="font-display text-lg font-semibold">Novo plano</h2>
            <div>
                <x-input-label for="code" value="Código" />
                <x-text-input id="code" name="code" class="mt-1 block w-full" required />
            </div>
            <div>
                <x-input-label for="name" value="Nome" />
                <x-text-input id="name" name="name" class="mt-1 block w-full" required />
            </div>
            <div>
                <x-input-label for="max_employees" value="Máx. colaboradores (1–5)" />
                <x-text-input id="max_employees" name="max_employees" type="number" min="1" max="5" class="mt-1 block w-full" required />
            </div>
            <div>
                <x-input-label for="description" value="Descrição" />
                <x-text-input id="description" name="description" class="mt-1 block w-full" />
            </div>
            <x-primary-button>Guardar</x-primary-button>
        </form>
    </div>
</x-app-layout>
