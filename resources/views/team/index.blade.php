<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="font-display text-2xl font-semibold tracking-tight text-ac-ink">Equipa</h1>
            <p class="mt-1 text-sm ac-muted">
                {{ $tenant->name }} · lugares {{ $seatsUsed }}/{{ $seatLimit }}
                @if ($tenant->plan)
                    · plano {{ $tenant->plan->name }}
                @endif
            </p>
        </div>
    </x-slot>

    @if (session('status'))
        <div class="mb-4 rounded-md border border-ac-border bg-ac-surface px-4 py-3 text-sm">{{ session('status') }}</div>
    @endif

    <div class="grid gap-4 lg:grid-cols-2">
        <div class="ac-panel overflow-hidden">
            <table class="min-w-full text-sm">
                <thead class="border-b border-ac-border bg-ac-surface text-left text-xs uppercase tracking-wide ac-muted">
                    <tr>
                        <th class="px-4 py-3">Pessoa</th>
                        <th class="px-4 py-3">Papel</th>
                        <th class="px-4 py-3">Posição</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($memberships as $membership)
                        <tr class="border-b border-ac-border/70 align-top">
                            <td class="px-4 py-3">
                                <div class="font-semibold">{{ $membership->user->name }}</div>
                                <div class="text-xs ac-muted">{{ $membership->user->email }}</div>
                            </td>
                            <td class="px-4 py-3">{{ $membership->role->label() }}</td>
                            <td class="px-4 py-3">
                                @if ($membership->isOwner())
                                    <span class="ac-muted">Acesso total</span>
                                @else
                                    <form method="POST" action="{{ route('team.position', $membership) }}" class="flex gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="position_id" class="ac-select" onchange="this.form.submit()">
                                            <option value="">—</option>
                                            @foreach ($positions as $position)
                                                <option value="{{ $position->id }}" @selected((int) $membership->position_id === (int) $position->id)>
                                                    {{ $position->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <form method="POST" action="{{ route('team.store') }}" class="ac-panel space-y-4 p-5">
            @csrf
            <h2 class="font-display text-lg font-semibold">Adicionar colaborador</h2>
            <x-input-error :messages="$errors->get('seats')" class="mt-0" />
            <div>
                <x-input-label for="name" value="Nome" />
                <x-text-input id="name" name="name" class="mt-1 block w-full" required />
            </div>
            <div>
                <x-input-label for="email" value="Email" />
                <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" required />
            </div>
            <div>
                <x-input-label for="password" value="Password temporária" />
                <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" required />
            </div>
            <div>
                <x-input-label for="position_id" value="Posição" />
                <select id="position_id" name="position_id" class="ac-select mt-1 block w-full">
                    <option value="">—</option>
                    @foreach ($positions as $position)
                        <option value="{{ $position->id }}">{{ $position->name }}</option>
                    @endforeach
                </select>
            </div>
            <x-primary-button>Adicionar</x-primary-button>
        </form>
    </div>
</x-app-layout>
