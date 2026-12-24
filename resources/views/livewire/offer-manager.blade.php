<div class="container p-6 mx-auto">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Gestión de Ofertas</h1>
        <button wire:click="create" class="px-4 py-2 text-white bg-blue-500 rounded-lg hover:bg-blue-600">
            Nueva Oferta
        </button>
    </div>

    <!-- Search -->
    <div class="mb-6">
        <input type="text" wire:model.live="search" placeholder="Buscar ofertas..."
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
    </div>

    <!-- Flash Messages -->
    @if (session()->has('success'))
    <div class="px-4 py-3 mb-4 text-green-700 bg-green-100 border border-green-400 rounded">
        {{ session('success') }}
    </div>
    @endif

    <!-- Offers Table -->
    <div class="overflow-hidden bg-white rounded-lg shadow">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Nombre
                    </th>
                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Descuento
                    </th>
                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Alcance
                    </th>
                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Fechas
                    </th>
                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Estado
                    </th>
                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Acciones
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($offers as $offer)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">{{ $offer->name }}</div>
                        <div class="text-sm text-gray-500">{{ Str::limit($offer->description, 50) }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap">
                        {{ $offer->discount_value }}{{ $offer->discount_type === 'percentage' ? '%' : '$' }}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900 capitalize whitespace-nowrap">
                        {{ $offer->scope }}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap">
                        <div>{{ $offer->start_date->format('d/m/Y') }}</div>
                        <div>{{ $offer->end_date->format('d/m/Y') }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                            {{ $offer->isActive() ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $offer->isActive() ? 'Activa' : 'Inactiva' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm font-medium whitespace-nowrap">
                        <button wire:click="edit({{ $offer->id }})"
                            class="mr-3 text-indigo-600 hover:text-indigo-900">Editar</button>
                        <button wire:click="toggleStatus({{ $offer->id }})"
                            class="mr-3 text-yellow-600 hover:text-yellow-900">
                            {{ $offer->is_active ? 'Desactivar' : 'Activar' }}
                        </button>
                        <button wire:click="delete({{ $offer->id }})"
                            wire:confirm="¿Estás seguro de eliminar esta oferta?"
                            class="text-red-600 hover:text-red-900">Eliminar</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $offers->links() }}
        </div>
    </div>

    <!-- Create/Edit Form Modal -->
    @if($showForm)
    <div class="fixed inset-0 z-50 w-full h-full overflow-y-auto bg-gray-600 bg-opacity-50">
        <div class="relative w-full max-w-4xl p-5 mx-auto bg-white border rounded-md shadow-lg top-20">
            <div class="mt-3">
                <h3 class="mb-4 text-lg font-medium text-gray-900">{{ $formTitle }}</h3>

                <form wire:submit="save">
                    <div class="grid grid-cols-1 gap-4 mb-4 md:grid-cols-2">
                        <!-- Name -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nombre</label>
                            <input type="text" wire:model="name"
                                class="block w-full p-2 mt-1 border border-gray-300 rounded-md shadow-sm">
                            @error('name') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <!-- Discount Type -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tipo de Descuento</label>
                            <select wire:model="discount_type"
                                class="block w-full p-2 mt-1 border border-gray-300 rounded-md shadow-sm">
                                <option value="percentage">Porcentaje</option>
                                <option value="fixed">Monto Fijo</option>
                            </select>
                        </div>

                        <!-- Discount Value -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">
                                Valor del Descuento
                                @if($discount_type === 'percentage')
                                (%)
                                @else
                                ($)
                                @endif
                            </label>
                            <input type="number" step="0.01" wire:model="discount_value"
                                class="block w-full p-2 mt-1 border border-gray-300 rounded-md shadow-sm">
                            @error('discount_value') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <!-- Scope -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Alcance</label>
                            <select wire:model="scope"
                                class="block w-full p-2 mt-1 border border-gray-300 rounded-md shadow-sm">
                                <option value="product">Productos Específicos</option>
                                <option value="category">Categorías</option>
                            </select>
                        </div>

                        <!-- Start Date -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Fecha de Inicio</label>
                            <input type="datetime-local" wire:model="start_date"
                                class="block w-full p-2 mt-1 border border-gray-300 rounded-md shadow-sm">
                            @error('start_date') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <!-- End Date -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Fecha de Fin</label>
                            <input type="datetime-local" wire:model="end_date"
                                class="block w-full p-2 mt-1 border border-gray-300 rounded-md shadow-sm">
                            @error('end_date') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Descripción</label>
                        <textarea wire:model="description" rows="3"
                            class="block w-full p-2 mt-1 border border-gray-300 rounded-md shadow-sm"></textarea>
                    </div>

                    <!-- Selected Items -->
                    <div class="mb-4">
                        <label class="block mb-2 text-sm font-medium text-gray-700">
                            @if($scope === 'product')
                            Productos Aplicables
                            @else
                            Categorías Aplicables
                            @endif
                        </label>

                        <!-- En la sección de productos -->
                        @if($scope === 'product')
                        <div class="grid grid-cols-1 gap-2 overflow-y-auto md:grid-cols-2 max-h-60">
                            @foreach($products as $product)
                            <label class="flex items-center space-x-2">
                                <input type="checkbox" wire:model="selectedProducts" value="{{ $product->id }}"
                                    class="text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                <span class="text-sm">{{ $product->name }} - ${{ $product->list_price }}</span>
                            </label>
                            @endforeach
                        </div>
                        @error('selectedProducts') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        @else
                        <!-- En la sección de categorías -->
                        <div class="grid grid-cols-1 gap-2 overflow-y-auto md:grid-cols-2 max-h-60">
                            @foreach($categories as $category)
                            <label class="flex items-center space-x-2">
                                <input type="checkbox" wire:model="selectedCategories" value="{{ $category->id }}"
                                    class="text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                <span class="text-sm">{{ $category->name }}</span>
                            </label>
                            @endforeach
                        </div>
                        @error('selectedCategories') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        @endif
                    </div>

                    <!-- Active Status -->
                    <div class="mb-4">
                        <label class="flex items-center">
                            <input type="checkbox" wire:model="is_active"
                                class="text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            <span class="ml-2 text-sm text-gray-700">Oferta Activa</span>
                        </label>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex justify-end pt-4 space-x-3 border-t">
                        <button type="button" wire:click="$set('showForm', false)"
                            class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-gray-900">
                            Cancelar
                        </button>
                        <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-white bg-blue-500 rounded-md hover:bg-blue-600">
                            {{ $offerId ? 'Actualizar' : 'Crear' }} Oferta
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>