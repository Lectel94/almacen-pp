<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Nuevo Reporte de Bug</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .header {
            background-color: #dc3545;
            color: white;
            padding: 10px;
            text-align: center;
            border-radius: 5px 5px 0 0;
            margin: -20px -20px 20px -20px;
        }

        .info {
            margin-bottom: 15px;
            padding: 10px;
            background-color: #f8f9fa;
            border-left: 4px solid #dc3545;
        }

        .label {
            font-weight: bold;
            color: #555;
        }

        .content {
            margin: 20px 0;
        }

        .footer {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
            font-size: 12px;
            color: #777;
            text-align: center;
        }

        .badge {
            display: inline-block;
            padding: 3px 8px;
            background-color: #28a745;
            color: white;
            border-radius: 3px;
            font-size: 12px;
        }

        .button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 15px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h2>🐛 Nuevo Reporte de Bug</h2>
        </div>

        <p><strong>Se ha recibido un nuevo reporte de bug en la aplicación.</strong></p>

        <div class="info">
            <p><span class="label">📋 ID:</span> #{{ $bugReport->id }}</p>
            <p><span class="label">👤 Reportado por:</span> {{ $bugReport->user ? $bugReport->user->name . ' (' .
                $bugReport->user->email . ')' : 'Invitado (sin sesión)' }}</p>
            <p><span class="label">📅 Fecha:</span> {{ $bugReport->created_at->format('d/m/Y H:i:s') }}</p>
            <p><span class="label">🌐 Navegador:</span> {{ $bugReport->browser ?? 'No disponible' }}</p>
        </div>

        <div class="content">
            <h3>📌 Título:</h3>
            <p>{{ $bugReport->title }}</p>

            <h3>📝 Descripción del problema:</h3>
            <p>{{ $bugReport->description }}</p>

            <h3>🔗 URL donde ocurrió:</h3>
            <p><a href="{{ $bugReport->url }}">{{ $bugReport->url }}</a></p>

            <h3>🖼️ Captura de pantalla:</h3>
            <p>
                @if($bugReport->image_path)
                <span class="badge">✓ Hay una captura de pantalla adjunta</span>
                <br>
                <small>Puedes ver la imagen en el panel de administración de la web</small>
                @else
                <span class="badge" style="background-color: #6c757d;">✗ No se adjuntó captura de pantalla</span>
                @endif
            </p>
        </div>

        <div class="footer">
            <p>Este reporte ha sido registrado en el sistema. Por favor, revisa el panel de administración para
                gestionarlo.</p>
            <a href="{{ route('admin.bug-reports') }}" class="button">Ver todos los reportes</a>
            <p style="margin-top: 15px;">Este es un mensaje automático, por favor no responder.</p>
        </div>
    </div>
</body>

</html>