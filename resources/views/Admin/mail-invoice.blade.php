<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Factura de tu compra</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
            line-height: 1.6;
        }

        .header {
            background-color: #f8f8f8;
            padding: 10px;
            text-align: center;
        }

        .content {
            padding: 20px;
        }

        .details {
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 8px 12px;
            border: 1px solid #ddd;
        }

        th {
            background-color: #f0f0f0;
        }

        .footer {
            margin-top: 30px;
            font-size: 0.9em;
            color: #555;
            text-align: center;
        }
    </style>
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body style="max-width: 900px;margin: 0 auto;">
    <div style="text-align: center; margin-bottom: 10px;" class="flex justify-center">
        <img src="https://latinsflavors.com/img/logo3.png" alt="Logo" style="width: 120px; height: auto;">
    </div>
    <div class="container-fluid header" style="background-color: rgb(246, 246, 107)">
        <h1 style="font-size: 40px;">Gracias por tu compra</h1>
    </div>
    <div class="container-fluid content">
        <p><strong>Hola {{ $order->user->name ?? 'Cliente' }},</strong></p>
        <p>Este correo confirma la compra que realizaste con nosotros. Adjunta a este mensaje encontrarás tu factura en
            formato PDF.</p>

        <h3>Detalle de la Orden</h3>
        <div class="details">
            <p><strong>Número de Orden:</strong> {{ $order->number }}</p>
            <p><strong>Fecha de compra:</strong> {{ $order->created_at->format('d/m/Y') }}</p>
            <p><strong>Total:</strong> ${{ number_format($order->total, 2, ',', '.') }}</p>
        </div>

        <h3>Productos</h3>
        <table>
            <thead>
                <tr>
                    <th style="background-color: rgb(235, 235, 138)">Producto</th>
                    <th style="background-color: rgb(235, 235, 138)">Cantidad</th>
                    <th style="background-color: rgb(235, 235, 138)">Precio unitario</th>
                    <th style="background-color: rgb(235, 235, 138)">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->orderDetails as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>$ {{ number_format($item->unit_price, 2, ',', '.') }}</td>
                    <td>$ {{ number_format($item->total_price, 2, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <p>Gracias por confiar en nosotros.</p>
        <p>Saludos cordiales,</p>
        <p><strong>Latin Flavors Distribution LLC</strong></p>
        <p>15600 Masha St, Pflugerville, TX 78728</p>
        <p>Teléfono: 8328979411</p>
    </div>
    <div class="container-fluid footer">
        <p>Este es un mensaje automático. Por favor, no respondas a este correo.</p>
    </div>
</body>

</html>