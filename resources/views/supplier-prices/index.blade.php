<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="font-display text-2xl font-semibold tracking-tight text-ac-ink">Preços por chef</h1>
            <p class="mt-1 text-sm ac-muted">
                O mesmo item pode ter preços diferentes por tenant/chef.
            </p>
        </div>
    </x-slot>

    @if (session('status'))
        <div class="mb-4 rounded-md border border-ac-border bg-ac-surface px-4 py-3 text-sm">{{ session('status') }}</div>
    @endif

    <div class="grid gap-4 @if($mode === 'supplier') lg:grid-cols-2 @endif">
        <div class="ac-panel overflow-hidden">
            <table class="min-w-full text-sm">
                <thead class="border-b border-ac-border bg-ac-surface text-left text-xs uppercase tracking-wide ac-muted">
                    <tr>
                        <th class="px-4 py-3">Item</th>
                        @if ($mode === 'supplier')
                            <th class="px-4 py-3">Chef</th>
                        @else
                            <th class="px-4 py-3">Fornecedor</th>
                        @endif
                        <th class="px-4 py-3">Preço</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($prices as $price)
                        <tr class="border-b border-ac-border/70">
                            <td class="px-4 py-3">
                                <div class="font-semibold">{{ $price->item_label }}</div>
                                <div class="font-mono text-xs ac-muted">{{ $price->item_key }} · {{ $price->unit }}</div>
                            </td>
                            <td class="px-4 py-3">
                                @if ($mode === 'supplier')
                                    {{ $price->chefTenant?->name }}
                                @else
                                    {{ $price->supplierTenant?->name }}
                                @endif
                            </td>
                            <td class="px-4 py-3 font-semibold">{{ amigochef_money($price->price) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-6 text-sm ac-muted">Sem preços.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($mode === 'supplier')
            <form method="POST" action="{{ route('supplier-prices.store') }}" class="ac-panel space-y-4 p-5">
                @csrf
                <h2 class="font-display text-lg font-semibold">Definir preço para um chef</h2>
                <div>
                    <x-input-label for="chef_tenant_id" value="Chef" />
                    <select id="chef_tenant_id" name="chef_tenant_id" class="ac-select mt-1 block w-full" required>
                        @foreach ($chefs as $chef)
                            <option value="{{ $chef->id }}">{{ $chef->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="item_key" value="Chave do item" />
                    <x-text-input id="item_key" name="item_key" class="mt-1 block w-full" placeholder="tomate-rama" required />
                </div>
                <div>
                    <x-input-label for="item_label" value="Nome" />
                    <x-text-input id="item_label" name="item_label" class="mt-1 block w-full" required />
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <x-input-label for="unit" value="Unidade" />
                        <x-text-input id="unit" name="unit" class="mt-1 block w-full" value="kg" required />
                    </div>
                    <div>
                        <x-input-label for="price" value="Preço" />
                        <x-text-input id="price" name="price" type="number" step="0.0001" min="0" class="mt-1 block w-full" required />
                    </div>
                </div>
                <x-primary-button>Guardar preço</x-primary-button>
            </form>
        @endif
    </div>
</x-app-layout>
