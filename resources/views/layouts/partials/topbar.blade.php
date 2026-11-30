<header class="sticky top-0 z-20 border-b border-ac-border bg-ac-raised/90 backdrop-blur">
    <div class="flex items-center gap-3 px-4 py-3 sm:px-6 lg:px-8">
        <button
            type="button"
            class="ac-btn ac-btn-ghost lg:hidden"
            @click="sidebarOpen = true"
            aria-label="Abrir menu"
        >
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
            </svg>
        </button>

        <div class="min-w-0 flex-1">
            <div class="text-xs font-semibold uppercase tracking-[0.14em] ac-muted">Inventário</div>
            <div class="truncate text-sm font-semibold text-ac-ink">
                {{ $activeInventoryContext?->name ?? 'Sem contexto' }}
            </div>
        </div>

        <div class="hidden items-center gap-2 sm:flex" x-data="{ open: false }">
            <label for="inventory-context" class="sr-only">Contexto de inventário</label>
            <form method="POST" id="inventory-context-form" class="flex items-center gap-2">
                @csrf
                <select
                    id="inventory-context"
                    class="ac-select min-w-[14rem]"
                    x-ref="contextSelect"
                    @change="
                        const id = $event.target.value;
                        $el.form.action = '{{ url('/inventory-context') }}/' + id + '/switch';
                        $el.form.submit();
                    "
                >
                    @forelse ($availableInventoryContexts ?? [] as $context)
                        <option
                            value="{{ $context->id }}"
                            @selected(($activeInventoryContext?->id ?? null) === $context->id)
                        >
                            {{ $context->name }} ({{ $context->type->label() }})
                        </option>
                    @empty
                        <option value="">Sem contextos</option>
                    @endforelse
                </select>
            </form>
        </div>

        {{-- Mobile context selector --}}
        <div class="sm:hidden" x-data="{ open: false }">
            <button type="button" class="ac-btn ac-btn-ghost" @click="open = !open">
                Contexto
            </button>
            <div
                x-show="open"
                @click.outside="open = false"
                class="absolute right-4 top-14 z-30 w-72 ac-panel p-3"
                style="display: none;"
            >
                <form method="POST" class="space-y-2">
                    @csrf
                    <select
                        class="ac-select"
                        @change="
                            const id = $event.target.value;
                            $el.form.action = '{{ url('/inventory-context') }}/' + id + '/switch';
                            $el.form.submit();
                        "
                    >
                        @foreach ($availableInventoryContexts ?? [] as $context)
                            <option
                                value="{{ $context->id }}"
                                @selected(($activeInventoryContext?->id ?? null) === $context->id)
                            >
                                {{ $context->name }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>
        </div>

        <div class="relative" x-data="{ open: false }">
            <button
                type="button"
                class="ac-btn ac-btn-ghost"
                @click="open = !open"
                aria-haspopup="menu"
                :aria-expanded="open.toString()"
            >
                <span class="max-w-[8rem] truncate">{{ Auth::user()->name }}</span>
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/>
                </svg>
            </button>
            <div
                x-show="open"
                @click.outside="open = false"
                class="absolute right-0 mt-2 w-48 ac-panel py-1"
                style="display: none;"
            >
                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm hover:bg-ac-accent-muted">Perfil</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full px-4 py-2 text-left text-sm hover:bg-ac-accent-muted">
                        Terminar sessão
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
