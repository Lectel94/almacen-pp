<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />

    <title>Invoice {{ $invoice->number }}</title>


    <style>
        @page {
            margin: 80px;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .logo {
            width: 150px;
        }

        .company-info {
            text-align: right;
            font-size: 10px;
        }

        h1 {
            text-align: center;
            margin-top: 20px;
            font-size: 18px;
        }

        .info-section {
            display: flex;
            justify-content: space-between;
            margin-top: 5px;
        }

        .section {
            width: 45%;
            font-size: 10px;
        }

        .section h3 {
            margin-bottom: 5px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }

        table,
        th,
        td {}

        th {
            background-color: #f0f0f0;
            font-weight: normal;
        }

        th,
        td {
            padding: 2px 4px;
            font-size: 10px;
            text-align: justify;
        }

        .totals {
            margin-top: 10px;
            width: 100%;
            border: none;
        }

        .totals td {
            border: none;
            padding: 4px 8px;
            font-weight: bold;
        }

        p {
            margin-bottom: 0px !important;
        }

        /* Estilo para el aviso de 24 horas */
        .disclaimer {
            margin-top: 30px;
            padding: 10px;

            text-align: center;
            font-size: 11px;
            color: #333;
            font-weight: bold;

        }

        .disclaimer-warning {
            color: #333;
            font-size: 13px;
            text-transform: uppercase;
        }
    </style>


</head>

<body>
    <!-- Encabezado principal con logo y título -->
    <table class="header-table" cellpadding="0" cellspacing="0">
        <tr>
            <td style="width: 60%;">
                <img src="{{ public_path('/img/logo2.jpg') }}" width="90" />
            </td>
            <td style="width: 40%;text-align: justify;color:rgb(82, 177, 232);">
                <h1 style="color: #0490bd;text-align: justify;">Invoice</h1>
            </td>
        </tr>
    </table>

    @php
    $order = $invoice->order;
    $vendedor = $order->vendedor ?? null;
    @endphp

    {{-- ... tu bloque existente de datos del cliente ... --}}



    <!-- Datos de empresa y del invoice -->
    <table class="info" cellpadding="0" cellspacing="0">
        <tr>
            <td class="client-info" style="width: 60%;">
                <p>Latin Flavors Distribution LLC</p>
                <p>15600 Marsha St</p>
                <p>Pflugerville, TX 78728</p>
                <p>Office Phone: 7372978754</p>
                <p>cubangroceries@gmail.com</p>
            </td>
            <td class="client-info client-info-right" style="width: 40%;">
                <p><strong>Invoice Number:</strong> {{ $invoice->order->number }}</p>
                <p><strong>Invoice Date:</strong> {{ $invoice->issued_date }}</p>
                <p><strong>Payment Terms:</strong> Due On Receipt</p>
                <p><strong>Invoice Due Date:</strong> {{ $invoice->issued_date }}</p>
                <p><strong>Invoice Amount:</strong> ${{ number_format($invoice->total_amount, 2) }}</p>
                <p><strong>Created By:</strong> @if(Auth::check() && Auth::user()->hasAnyRole(['Admin', 'Vendedor',
                    'Almacen'])) {{ Auth::user()->name }} @else Jose Alejandro Madrigal Monzon @endif</p>
                @if($vendedor)
                <p><strong>Vendedor:</strong> {{ $vendedor->name }} | {{ $vendedor->phone }}
                </p>
                @endif

            </td>
        </tr>
    </table>

    <!-- Información del cliente y envío -->
    <table class="info" cellpadding="10" cellspacing="0" style="margin-top:5px;">
        <tr>
            <td class="client-info" style="width: 60%;">
                <h3>Bill To:</h3>
                {{ $invoice->order->company_name ? $invoice->order->company_name : $invoice->order->first_name .' '.
                $invoice->order->last_name }}

            </td>
            <td class="client-info client-info-right" style="width: 40%;">
                <h3>Ship To:</h3>
                {{ $invoice->order->company_name ? $invoice->order->company_name : $invoice->order->first_name .' '.
                $invoice->order->last_name }}
            </td>
        </tr>

        <tr>
            <td colspan="2">

                <h3>Address:</h3>
                <Address>{{ $invoice->order->address ? $invoice->order->address : $invoice->order->user->address }}
                </Address>

            </td>
        </tr>
    </table>


    <!-- Tabla de detalles -->
    <table border="1">
        <thead>
            <tr>
                <th>Product </th>
                <th>Product Name</th>
                <th>Quantity</th>
                <th>Unit Price</th>
                <th>Taxable</th>
                <th>Total</th>
            </tr>
        </thead>
        @php
        $sortedDetails = $invoice->order->orderDetails->sortBy(function($detail) {
        return $detail->product->name ?? '';
        });
        @endphp
        <tbody>
            @foreach($sortedDetails as $detail)
            <tr>
                <td>{{ $detail->product->barcode ?? 'N/A' }}</td>
                <td>{{ $detail->product->name }}</td>
                <td>{{ $detail->quantity }}</td>
                <td>{{ number_format($detail->unit_price, 2) }}</td>
                <td></td>
                <td>{{ number_format($detail->quantity * $detail->unit_price, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Total -->
    <div style="float: right;">
        <table class="totals" style="margin-top:10px;margin-bottom: 10px;">

            <tr>
                <td>Subtotal:</td>
                <td>@if($invoice->coupon_code) ${{ number_format(($invoice->order->discount_amount +
                    $invoice->total_amount), 2) }} @else ${{
                    number_format($invoice->total_amount, 2) }} @endif</td>
            </tr>

            @if($invoice->coupon_code)
            <tr>
                <td>Cupón:</td>
                <td>{{ $invoice->coupon_code }}</td>
            </tr>
            <tr>
                <td>Descuento:</td>
                <td>${{ number_format($invoice->order->discount_amount, 2) }}</td>
            </tr>
            @endif

            <tr>
                <td>Total:</td>
                <td>${{ number_format($invoice->total_amount, 2) }}</td>
            </tr>
        </table>
    </div>

    @if($invoice->order->productReplacements->isEmpty())
    @else
    <br>
    <h3>Products Replacements:</h3>
    <table border="1">
        <thead>
            <tr>
                <th>Product </th>
                <th>Product Name</th>
                <th>Quantity</th>
                <th>Reason</th>

            </tr>
        </thead>
        @php
        $sortedDetails = $invoice->order->productReplacements->sortBy(function($detail) {
        return $detail->replacement_product->name ?? '';
        });
        @endphp
        <tbody>
            @foreach($sortedDetails as $detail)
            <tr>
                <td>{{ $detail->replacement_product->barcode ?? 'N/A' }}</td>
                <td>{{ $detail->replacement_product->name }}</td>
                <td>{{ $detail->quantity }}</td>
                <td>{{ $detail->reason }}</td>

            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    <!-- AVISO DE 24 HORAS - Agregado al final -->
    <div class="disclaimer" style="margin-top:10px;">
        <p class="disclaimer-warning">
            *****************************************************************************************************************************
        </p>

        <p style="color: #666; font-size: 12px; font-weight: bold;">
            No reclamaciones después de 24 horas.

        </p>
        <p style="font-size: 12px; color: #666; margin-top: 5px;font-weight: bold;">
            Claims are not allowed after 24 hours .
        </p>
        <p class="disclaimer-warning">
            *****************************************************************************************************************************
        </p>
    </div>

</body>

</html>