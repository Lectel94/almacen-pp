<div>
    @if ($isOpen && $report)
    <div id="vendedorSalesModalOverlay"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-50">
        <div id="vendedorSalesModalContent"
            class="w-full max-w-4xl bg-white rounded-lg shadow-xl max-h-[90vh] flex flex-col">

            {{-- Header --}}
            <div class="flex items-center justify-between px-6 py-4 border-b">
                <h2 class="text-lg font-semibold text-gray-800">
                    {{ __('Ventas por Vendedor') }}
                </h2>
                <button wire:click="close" class="text-gray-500 hover:text-gray-800">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            {{-- Filtros: fechas + vendedor --}}
            <div class="flex flex-wrap items-end gap-3 px-6 py-3 border-b bg-gray-50">
                <div>
                    <label class="block mb-1 text-xs font-semibold text-gray-600">{{ __('Desde') }}</label>
                    <input type="date" wire:model.live="startDate" class="px-3 py-1.5 border rounded-md text-sm">
                </div>
                <div>
                    <label class="block mb-1 text-xs font-semibold text-gray-600">{{ __('Hasta') }}</label>
                    <input type="date" wire:model.live="endDate" class="px-3 py-1.5 border rounded-md text-sm">
                </div>
                <div>
                    <label class="block mb-1 text-xs font-semibold text-gray-600">{{ __('Vendedor') }}</label>
                    <select wire:model.live="filterVendedorId" class="px-3 py-1.5 border rounded-md text-sm">
                        <option value="">{{ __('Todos') }}</option>
                        @foreach ($this->vendedoresOptions as $v)
                        <option value="{{ $v->id }}">{{ $v->name }}</option>
                        @endforeach
                    </select>
                </div>
                <button wire:click="resetToCurrentMonth"
                    class="px-3 py-1.5 text-sm text-white bg-gray-500 rounded-md hover:bg-gray-600">
                    {{ __('Mes actual') }}
                </button>
                <button type="button" onclick="printVendedorReport()"
                    class="px-3 py-1.5 text-sm text-white bg-blue-600 rounded-md hover:bg-blue-700 ml-auto">
                    <i class="mr-1 fas fa-print"></i>
                    {{ __('Imprimir') }}
                </button>
            </div>

            {{-- Error --}}
            @if ($report['error'])
            <div class="px-6 py-3 text-sm text-red-700 bg-red-100 border-b">
                {{ $report['error'] }}
            </div>
            @endif

            {{-- Tabla (este bloque es lo que se imprime) --}}
            <div id="vendedorPrintArea" class="flex-1 px-6 py-3 overflow-y-auto">
                {{-- Encabezado solo visible al imprimir --}}
                <div class="print-only" style="display:none;">
                    <h1 style="font-size:18px; font-weight:bold; margin-bottom:6px;">
                        {{ __('Reporte de Ventas por Vendedor') }}
                    </h1>
                    @if ($report['start'] && $report['end'])
                    <p style="font-size:12px; color:#555; margin:0 0 12px;">
                        {{ __('Período') }}: {{ $report['start']->format('Y-m-d') }} →
                        {{ $report['end']->format('Y-m-d') }}
                        &nbsp;|&nbsp;
                        {{ __('Generado') }}: {{ now()->format('Y-m-d H:i') }}
                        @if ($filterVendedorId)
                        &nbsp;|&nbsp;
                        {{ __('Vendedor') }}:
                        {{ $this->vendedoresOptions->firstWhere('id', $filterVendedorId)?->name }}
                        @endif
                    </p>
                    @endif
                </div>

                @if ($report['vendedores']->isEmpty())
                <p class="py-6 text-center text-gray-500">
                    {{ __('No hay vendedores registrados') }}
                </p>
                @else
                <table class="w-full text-sm" style="border-collapse:collapse;">
                    <thead class="text-gray-700 bg-gray-100">
                        <tr>
                            <th class="px-3 py-2 text-left" style="border:1px solid #e5e7eb;">{{ __('Vendedor') }}</th>
                            <th class="px-3 py-2 text-center" style="border:1px solid #e5e7eb;">{{ __('Clientes') }}
                            </th>
                            <th class="px-3 py-2 text-center" style="border:1px solid #e5e7eb;">{{ __('Órdenes') }}</th>
                            <th class="px-3 py-2 text-right" style="border:1px solid #e5e7eb;">{{ __('Ventas') }}</th>
                            <th class="px-3 py-2 text-right" style="border:1px solid #e5e7eb;">{{ __('Salario (3%)') }}
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($report['vendedores'] as $v)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-3 py-2" style="border:1px solid #e5e7eb;">
                                <div class="font-medium text-gray-800">{{ $v['name'] }}</div>
                                <div class="text-xs text-gray-500">{{ $v['email'] }}</div>
                            </td>
                            <td class="px-3 py-2 text-center" style="border:1px solid #e5e7eb;">
                                <span class="px-2 py-0.5 bg-blue-100 text-blue-700 rounded text-xs">
                                    {{ $v['clientes_count'] }}
                                </span>
                            </td>
                            <td class="px-3 py-2 text-center" style="border:1px solid #e5e7eb;">
                                <div class="font-semibold text-gray-800">{{ $v['orders_count'] }}</div>
                                @if (count($v['cancelled_orders']) > 0)
                                <div style="margin-top:4px;">
                                    <span
                                        style="display:inline-block; padding:1px 6px; background:#fee2e2; color:#b91c1c; border-radius:4px; font-size:11px; font-weight:600;"
                                        title="{{ __('Canceladas') }}: {{ implode(', ', $v['cancelled_orders']) }}">
                                        <i class="fas fa-ban"></i> {{ count($v['cancelled_orders']) }}
                                    </span>
                                    <div style="font-size:10px; color:#dc2626; margin-top:2px; line-height:1.2;">
                                        {{ implode(', ', $v['cancelled_orders']) }}
                                    </div>
                                </div>
                                @endif
                            </td>
                            <td class="px-3 py-2 text-right text-gray-800" style="border:1px solid #e5e7eb;">
                                ${{ number_format($v['ventas'], 2, '.', ',') }}
                            </td>
                            <td class="px-3 py-2 text-right" style="border:1px solid #e5e7eb;">
                                <span class="px-2 py-0.5 bg-green-100 text-green-800 rounded font-medium">
                                    ${{ number_format($v['salario'], 2, '.', ',') }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="font-semibold bg-gray-100">
                        <tr>
                            <td class="px-3 py-2 text-left" colspan="3" style="border:1px solid #e5e7eb;">
                                {{ __('Total') }}
                            </td>
                            <td class="px-3 py-2 text-right" style="border:1px solid #e5e7eb;">
                                ${{ number_format($report['totals']['ventas'], 2, '.', ',') }}
                            </td>
                            <td class="px-3 py-2 text-right text-green-700" style="border:1px solid #e5e7eb;">
                                ${{ number_format($report['totals']['salario'], 2, '.', ',') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>

                {{-- Firmas solo al imprimir --}}
                <div class="print-only" style="display:none; margin-top:40px;">
                    <table style="width:100%; font-size:12px; margin-top:60px;">
                        <tr>
                            <td style="text-align:center; width:50%;">
                                _______________________________<br>
                                {{ __('Firma Administración') }}
                            </td>
                            <td style="text-align:center; width:50%;">
                                _______________________________<br>
                                {{ __('Firma Vendedor') }}
                            </td>
                        </tr>
                    </table>
                </div>
                @endif
            </div>

            {{-- Footer --}}
            <div class="flex items-center justify-between px-6 py-3 border-t bg-gray-50">
                <div class="text-xs text-gray-600">
                    @if ($report['start'] && $report['end'])
                    {{ __('Período') }}:
                    {{ $report['start']->format('Y-m-d') }} → {{ $report['end']->format('Y-m-d') }}
                    @endif
                </div>
                <button wire:click="close" class="px-4 py-2 text-sm bg-gray-300 rounded-md hover:bg-gray-400">
                    {{ __('store.btn_cerrar') ?? 'Cerrar' }}
                </button>
            </div>
        </div>
    </div>
    @endif

    @push('js-livewire')
    <script>
        function printVendedorReport() {
        const overlay = document.getElementById('vendedorSalesModalOverlay');
        if (!overlay) return;

        // 1. Tomar el contenido de la tabla del modal
        const content = document.getElementById('vendedorSalesModalContent');

        // 2. Clonar el nodo para no alterar el modal abierto
        const clone = content.cloneNode(true);

        // 3. Eliminar lo que no queremos en papel: header buttons, filtros, footer botones
        clone.querySelectorAll('button, select, input').forEach(el => el.remove());
        // ocultar el header del modal (con la X)
        const modalHeader = clone.querySelector('.border-b:first-child');
        // (opcional) quitamos el header con la X y el footer de botones
        const footer = clone.querySelector('.border-t.bg-gray-50');
        if (footer) footer.remove();

        // 4. Mostrar elementos print-only del clon
        clone.querySelectorAll('.print-only').forEach(el => {
            el.style.display = 'block';
        });

        // 5. Quitar clases que limitan altura para que se imprima completo
        clone.style.maxHeight = 'none';
        clone.style.overflow = 'visible';
        clone.querySelectorAll('.overflow-y-auto').forEach(el => {
            el.style.overflow = 'visible';
            el.style.maxHeight = 'none';
        });

        // 6. Abrir ventana limpia y escribir solo el reporte
        const win = window.open('', '_blank', 'width=900,height=700');
        if (!win) {
            alert('Permite las ventanas emergentes para imprimir.');
            return;
        }

        win.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset="utf-8">
                <title>{{ __('Reporte de Ventas por Vendedor') }}</title>
                <style>
                    * { box-sizing: border-box; }
                    body {
                        font-family: Arial, Helvetica, sans-serif;
                        color: #111;
                        padding: 24px;
                        margin: 0;
                    }
                    h1 { font-size: 18px; margin: 0 0 6px; }
                    table { width: 100%; border-collapse: collapse; margin-top: 8px; }
                    th, td {
                        border: 1px solid #999;
                        padding: 6px 8px;
                        font-size: 12px;
                        vertical-align: top;
                    }
                    th { background: #f0f0f0; text-align: left; }
                    .text-right { text-align: right; }
                    .text-center { text-align: center; }
                    .font-medium { font-weight: 600; }
                    .font-semibold { font-weight: 600; }
                    .text-xs { font-size: 11px; color: #555; }
                    .text-green-700 { color: #15803d; font-weight: 600; }
                    .print-only { display: block !important; }
                    @page { size: portrait; margin: 15mm; }
                    @media print {
                        body { padding: 0; }
                        .no-print { display: none !important; }
                    }
                        .cancelled-badge {
                            display: inline-block;
                            padding: 1px 6px;
                            background: #fee2e2;
                            color: #b91c1c;
                            border-radius: 4px;
                            font-size: 11px;
                            font-weight: 600;
                        }
                        .cancelled-list {
                            font-size: 10px;
                            color: #dc2626;
                            margin-top: 2px;
                            line-height: 1.2;
                        }
                </style>
            </head>
            <body>
                ${clone.innerHTML}
            </body>
            </html>
        `);

        win.document.close();
        win.focus();

        // Esperar que cargue estilos y lanzar print
        setTimeout(() => {
            win.print();
        }, 300);
    }
    </script>
    @endpush
</div>