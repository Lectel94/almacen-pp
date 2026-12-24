@props(['order'])

<div class="w-full max-w-sm mx-auto" x-data="{ open: false }">
    <!-- Botón para abrir el modal -->
    <button @click="open = true" class="px-4 py-2 font-semibold text-white bg-blue-600 rounded hover:bg-blue-700">
        {{ __('store.ver_detalles') }}
    </button>

    <!-- Modal con Alpine -->
    <div x-show="open" style="display: none;" @keydown.escape.window="open = false"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
        <!-- Contenedor del modal para centrar -->
        <div @click.away="open = false"
            class="w-full max-w-4xl max-h-full p-4 mx-4 overflow-y-auto bg-white rounded-lg shadow-xl sm:mx-6 md:mx-8 lg:mx-12">
            <!-- Encabezado -->
            <div class="flex items-center justify-between mb-4">
                <h5 class="text-xl font-semibold text-gray-800">{{ __('store.detalles_dela_orden') }} #{{ $order->number
                    }}</h5>
                <button @click="open = false" class="text-gray-600 hover:text-gray-800">&times;</button>
            </div>

            <button onclick="imprimirOrden({{ $order->id }})" type="button" style="float: inline-end"
                class="btn btn-link" id="imprimirModal" title="Imprimir">
                <i class="fas fa-print"></i>
            </button>

            <!-- Contenido -->
            <div class="space-y-4" id="contenidoImprimir{{ $order->id }}">


                {{-- Información de la orden --}}
                <div>
                    {{-- <h6 class="mb-2 text-lg font-semibold">Información de la Orden</h6> --}}
                    <p><strong>{{ __('store.number') }}:</strong> {{ $order->number }}</p>
                    <p><strong>{{ __('store.name') }}:</strong> {{ $order->first_name }} {{ $order->last_name }}
                    </p>
                    <p><strong>{{ __('store.empresa') }}:</strong> {{ $order->company_name ?? 'N/A' }}</p>
                    <p><strong>{{ __('store.direccion') }}:</strong> {{ $order->address }}</p>
                    <p><strong>{{ __('store.city') }}:</strong> {{ $order->city }}</p>
                    <p><strong>{{ __('store.pais') }}:</strong> {{ $order->country }}</p>
                    <p><strong>{{ __('store.codigo_postal') }}:</strong> {{ $order->postcode }}</p>
                    <p><strong>{{ __('store.phone') }}:</strong> {{ $order->mobile }}</p>
                    <p><strong>{{ __('store.correo') }}:</strong> {{ $order->email }}</p>
                    <p><strong>{{ __('store.note') }}:</strong> {{ $order->notes }}</p>
                    <p><strong>{{ __('store.total') }}:</strong> ${{ number_format($order->total, 2) }}</p>
                    <p><strong>{{ __('store.status') }}:</strong> {{ $order->status->description }}</p>
                </div>
                @php
                $vendedor = $order->vendedor;
                @endphp

                @if($vendedor)
                <div class="mt-2 text-sm text-gray-700">
                    <strong>{{ __('Vendedor') }}:</strong> {{ $vendedor->name }}

                    @if($vendedor->phone)
                    &nbsp;|&nbsp; {{ $vendedor->phone }}
                    @endif
                </div>
                @endif

                {{-- Detalles productos --}}
                <div>
                    <h6 class="mb-2 text-lg font-semibold">{{ __('store.productos') }}</h6>
                    @if($order->orderDetails->isEmpty())
                    <p>{{ __('store.no_hay_detalles') }}</p>
                    @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full border border-gray-300 divide-y divide-gray-200 rounded-lg">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th
                                        class="px-2 py-1 text-sm font-medium text-left text-gray-700 border border-gray-300">
                                        {{ __('store.imagen') }}</th>
                                    <th <th
                                        class="px-2 py-1 text-sm font-medium text-left text-gray-700 border border-gray-300">
                                        {{ __('store.producto') }}</th>
                                    <th
                                        class="px-2 py-1 text-sm font-medium text-left text-gray-700 border border-gray-300">
                                        {{ __('store.cantidad') }}</th>
                                    <th
                                        class="px-2 py-1 text-sm font-medium text-right text-gray-700 border border-gray-300">
                                        {{ __('store.precio') }}</th>
                                    <th
                                        class="px-2 py-1 text-sm font-medium text-right text-gray-700 border border-gray-300">
                                        {{ __('store.total') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($order->orderDetails as $detail)
                                <tr>
                                    <td class="flex items-center justify-center px-2 py-1 border border-gray-300">

                                        <img src="{{ asset( $detail->product->image_url ? '/storage/'.$detail->product->image_url : '/img/logo3.png' )}}"
                                            alt="{{ $detail->product->name }}" class="object-cover w-12 h-12 rounded" />

                                    </td>
                                    <td class="px-2 py-1 border border-gray-300">{{ $detail->product->name ??
                                        __('store.eliminado') }}</td>
                                    <td class="px-2 py-1 border border-gray-300">{{ $detail->quantity }}</td>
                                    <td class="px-2 py-1 text-right border border-gray-300">${{
                                        number_format($detail->unit_price, 2) }}</td>
                                    <td class="px-2 py-1 text-right border border-gray-300">${{
                                        number_format($detail->total_price, 2) }}</td>
                                </tr>
                                @endforeach
                                @if ($order->coupon_code)
                                <tr>
                                    <td class="px-2 py-1 border border-gray-300" colspan="4"
                                        class="text-lg font-semibold">{{ __('store.descuento') }}: {{ __('store.code')
                                        }}({{ $order->coupon_code }})</td>
                                    <td class="px-2 py-1 font-semibold text-right border border-gray-300">${{
                                        number_format($order->discount_amount, 2) }}</td>
                                </tr>
                                @endif

                                <tr>
                                    <td class="px-2 py-1 border border-gray-300" colspan="4"
                                        class="text-lg font-semibold">{{ __('store.total_general') }}:</td>
                                    <td class="px-2 py-1 font-semibold text-right border border-gray-300">${{
                                        number_format($order->total, 2) }}</td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
                @if($order->productReplacements->isEmpty())
                @else
                <div>
                    <h6 class="mb-2 text-lg font-semibold">{{ __('store.productos_repuestos') }}</h6>
                    @if($order->productReplacements->isEmpty())
                    <p>{{ __('store.no_hay_detalles') }}</p>
                    @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full border border-gray-300 divide-y divide-gray-200 rounded-lg">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th
                                        class="px-2 py-1 text-sm font-medium text-left text-gray-700 border border-gray-300">
                                        {{ __('store.imagen') }}</th>
                                    <th <th
                                        class="px-2 py-1 text-sm font-medium text-left text-gray-700 border border-gray-300">
                                        {{ __('store.producto') }}</th>
                                    <th
                                        class="px-2 py-1 text-sm font-medium text-left text-gray-700 border border-gray-300">
                                        {{ __('store.cantidad') }}</th>
                                    <th
                                        class="px-2 py-1 text-sm font-medium text-left text-gray-700 border border-gray-300">
                                        {{ __('store.reason') }}</th>

                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($order->productReplacements as $detail)
                                <tr>
                                    <td class="flex items-center justify-center px-2 py-1 border border-gray-300">

                                        <img src="{{ asset( $detail->replacement_product->image_url ? '/storage/'.$detail->replacement_product->image_url : '/img/logo3.png' )}}"
                                            alt="{{ $detail->replacement_product->name }}"
                                            class="object-cover w-12 h-12 rounded" />

                                    </td>

                                    <td class="px-2 py-1 border border-gray-300">{{ $detail->replacement_product->name
                                        ??
                                        __('store.eliminado') }}</td>
                                    <td class="px-2 py-1 border border-gray-300">{{ $detail->quantity }}</td>
                                    <td class="px-2 py-1 text-right border border-gray-300">{{
                                        $detail->reason }}</td>

                                </tr>
                                @endforeach


                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
                @endif
            </div>

            <!-- Pie del modal -->
            <div class="flex justify-end mt-4">
                <button @click="open = false" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">
                    {{ __('store.btn_cerrar') }}
                </button>
            </div>
        </div>
    </div>
</div>