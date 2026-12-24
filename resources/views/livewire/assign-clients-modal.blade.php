<div>
    @if ($isOpen)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
        <div class="w-full max-w-2xl p-6 bg-white rounded-lg shadow-xl">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold">
                    Asignar clientes a: <span class="text-blue-600">{{ $vendedorName }}</span>
                </h2>
                <button wire:click="close" class="text-gray-500 hover:text-gray-800">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="mb-3">
                <input type="text" wire:model.live.debounce.300ms="search"
                    placeholder="Buscar por nombre, email o empresa..." class="w-full px-3 py-2 border rounded-lg">
            </div>

            <div class="overflow-y-auto border rounded-lg max-h-80">
                @forelse ($clientes as $cliente)
                <label class="flex items-start gap-3 p-3 border-b cursor-pointer hover:bg-gray-50">
                    <input type="checkbox" wire:model="selectedClients" value="{{ $cliente->id }}" class="mt-1">
                    <div class="flex-1">
                        <div class="font-medium">{{ $cliente->name }}</div>
                        <div class="text-sm text-gray-500">{{ $cliente->email }}</div>
                        @if ($cliente->business_name)
                        <div class="text-xs text-gray-400">{{ $cliente->business_name }}</div>
                        @endif
                    </div>
                    <span class="px-2 py-1 text-xs bg-gray-100 rounded">
                        {{ $cliente->roles->first()?->name }}
                    </span>
                </label>
                @empty
                <div class="p-4 text-center text-gray-500">
                    No hay clientes disponibles
                </div>
                @endforelse
            </div>

            <div class="flex justify-end gap-2 mt-4">
                <button wire:click="close" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">
                    {{ __('store.btn_cancelar') }}
                </button>
                <button wire:click="save" class="px-4 py-2 text-white bg-blue-500 rounded hover:bg-blue-600">
                    {{ __('store.btn_aceptar') }}
                </button>
            </div>
        </div>
    </div>
    @endif
</div>