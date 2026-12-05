<aside
    class="ac-sidebar fixed inset-y-0 left-0 z-40 flex w-72 flex-col ac-slide-in transition-transform duration-200 lg:static lg:translate-x-0"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
>
    <div class="flex items-center gap-3 border-b border-white/10 px-5 py-5">
        <div class="flex h-10 w-10 items-center justify-center rounded-md bg-ac-accent text-white shadow-sm">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M4 18c2-6 5-10 8-10s6 4 8 10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                <path d="M9 8c.5-2 1.5-3 3-3s2.5 1 3 3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                <circle cx="12" cy="18" r="1.4" fill="currentColor"/>
            </svg>
        </div>
        <div>
            <div class="ac-brand text-xl leading-none text-white">AmigoChef</div>
            <div class="mt-1 text-[11px] font-semibold uppercase tracking-[0.16em] text-ac-accent-muted/90">OS</div>
        </div>
    </div>

    <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4" aria-label="Navegação principal">
        @foreach ($navigationItems ?? [] as $item)
            @php
                $available = (bool) ($item['available'] ?? false);
                $route = $item['route'] ?? null;
                $isActive = $available && $route && request()->routeIs($route);
            @endphp

            @if ($available && $route)
                <a
                    href="{{ route($route) }}"
                    class="ac-nav-link {{ $isActive ? 'is-active' : '' }}"
                    @click="sidebarOpen = false"
                >
                    <span class="truncate">{{ $item['label'] }}</span>
                </a>
            @else
                <div class="ac-nav-link is-soon" title="Em breve" aria-disabled="true">
                    <span class="truncate">{{ $item['label'] }}</span>
                    <span class="ac-chip-soon">em breve</span>
                </div>
            @endif
        @endforeach
    </nav>

    <div class="border-t border-white/10 px-4 py-4 text-xs text-[#9fb3a8]">
        Tenant e contexto reforçados em sessão e base de dados.
    </div>
</aside>

