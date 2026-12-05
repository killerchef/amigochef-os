<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="font-display text-2xl font-semibold tracking-tight text-ac-ink">Posições</h1>
            <p class="mt-1 text-sm ac-muted">Pacotes de regras — o Owner só escolhe a posição.</p>
        </div>
    </x-slot>

    <div class="space-y-4">
        @foreach ($positions as $position)
            <form method="POST" action="{{ route('boss.positions.update', $position) }}" class="ac-panel space-y-3 p-5">
                @csrf
                @method('PUT')
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <div class="font-display text-lg font-semibold">{{ $position->name }}</div>
                        <div class="font-mono text-xs ac-muted">{{ $position->code }}</div>
                    </div>
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" name="is_active" value="1" @checked($position->is_active)>
                        Ativa
                    </label>
                </div>
                <x-text-input name="name" class="block w-full" :value="$position->name" required />
                <x-text-input name="description" class="block w-full" :value="$position->description" />
                <div class="grid gap-2 sm:grid-cols-2">
                    @foreach ($rules as $rule)
                        <label class="flex items-center gap-2 text-sm">
                            <input
                                type="checkbox"
                                name="rule_ids[]"
                                value="{{ $rule->id }}"
                                @checked($position->rules->contains('id', $rule->id))
                            >
                            <span>{{ $rule->name }} <span class="font-mono text-xs ac-muted">({{ $rule->code }})</span></span>
                        </label>
                    @endforeach
                </div>
                <x-primary-button>Atualizar</x-primary-button>
            </form>
        @endforeach

        <form method="POST" action="{{ route('boss.positions.store') }}" class="ac-panel space-y-3 p-5">
            @csrf
            <h2 class="font-display text-lg font-semibold">Nova posição</h2>
            <x-text-input name="code" class="block w-full" placeholder="Código" required />
            <x-text-input name="name" class="block w-full" placeholder="Nome" required />
            <x-text-input name="description" class="block w-full" placeholder="Descrição" />
            <div class="grid gap-2 sm:grid-cols-2">
                @foreach ($rules as $rule)
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" name="rule_ids[]" value="{{ $rule->id }}">
                        <span>{{ $rule->name }}</span>
                    </label>
                @endforeach
            </div>
            <x-primary-button>Criar posição</x-primary-button>
        </form>
    </div>
</x-app-layout>
