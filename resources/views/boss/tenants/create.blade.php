<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="font-display text-2xl font-semibold tracking-tight text-ac-ink">Novo tenant</h1>
            <p class="mt-1 text-sm ac-muted">Cria organização e proprietário inicial.</p>
        </div>
    </x-slot>

    <form method="POST" action="{{ route('boss.tenants.store') }}" class="ac-panel max-w-2xl space-y-4 p-5">
        @csrf

        <div>
            <x-input-label for="name" value="Nome" />
            <x-text-input id="name" name="name" class="mt-1 block w-full" :value="old('name')" required />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="slug" value="Slug (opcional)" />
            <x-text-input id="slug" name="slug" class="mt-1 block w-full" :value="old('slug')" />
            <x-input-error :messages="$errors->get('slug')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="type" value="Tipo" />
            <select id="type" name="type" class="ac-select mt-1 block w-full" required>
                @foreach ($types as $type)
                    <option value="{{ $type->value }}" @selected(old('type') === $type->value)>{{ $type->label() }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('type')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="plan_id" value="Plano (só chef)" />
            <select id="plan_id" name="plan_id" class="ac-select mt-1 block w-full">
                <option value="">—</option>
                @foreach ($plans as $plan)
                    <option value="{{ $plan->id }}" @selected((string) old('plan_id') === (string) $plan->id)>
                        {{ $plan->name }} ({{ $plan->max_employees }} colab.)
                    </option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('plan_id')" class="mt-2" />
        </div>

        <div class="border-t border-ac-border pt-4">
            <h2 class="font-display text-lg font-semibold">Proprietário</h2>
        </div>

        <div>
            <x-input-label for="owner_name" value="Nome" />
            <x-text-input id="owner_name" name="owner_name" class="mt-1 block w-full" :value="old('owner_name')" required />
            <x-input-error :messages="$errors->get('owner_name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="owner_email" value="Email" />
            <x-text-input id="owner_email" name="owner_email" type="email" class="mt-1 block w-full" :value="old('owner_email')" required />
            <x-input-error :messages="$errors->get('owner_email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="owner_password" value="Password" />
            <x-text-input id="owner_password" name="owner_password" type="password" class="mt-1 block w-full" required />
            <x-input-error :messages="$errors->get('owner_password')" class="mt-2" />
        </div>

        <div class="flex gap-3">
            <x-primary-button>Criar</x-primary-button>
            <a href="{{ route('boss.tenants.index') }}" class="ac-btn ac-btn-ghost">Cancelar</a>
        </div>
    </form>
</x-app-layout>
