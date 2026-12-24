<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Security Alert - Error {{ $code }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .security-container {
            max-width: 500px;
            width: 100%;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            text-align: center;
        }

        .security-icon {
            font-size: 4rem;
            margin-bottom: 20px;
        }

        h1 {
            font-size: 2rem;
            margin-bottom: 10px;
            color: #ff6b6b;
        }

        .error-code {
            font-size: 5rem;
            font-weight: bold;
            margin: 20px 0;
            color: #ffd93d;
        }

        .message {
            font-size: 1.1rem;
            line-height: 1.6;
            margin-bottom: 25px;
            opacity: 0.9;
        }

        .details {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            padding: 15px;
            margin-top: 20px;
            font-size: 0.9rem;
            text-align: left;
        }

        .details p {
            margin: 5px 0;
        }

        .action {
            margin-top: 25px;
        }

        .btn {
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }

        .footer {
            margin-top: 30px;
            font-size: 0.8rem;
            opacity: 0.7;
        }
    </style>
</head>

<body>
    <div class="security-container">
        <div class="security-icon">🔒</div>
        <h1>Security Alert</h1>
        <div class="error-code">{{ $code }}</div>

        <div class="message">
            @if($code == 403)
            Access to this resource has been denied for security reasons.
            @elseif($code == 419)
            Session expired or invalid security token.
            @elseif($code == 429)
            Too many requests detected. Please wait before trying again.
            @else
            Security policy violation detected.
            @endif
        </div>

        <div class="details">
            <p><strong>Timestamp:</strong> {{ $timestamp }}</p>
            <p><strong>Error Code:</strong> {{ $code }}</p>
            <p><strong>Status:</strong> Request blocked by security system</p>
            <p><em>This incident has been logged for security review.</em></p>
        </div>

        <div class="action">
            <a href="/" class="btn">Return to Homepage</a>
        </div>

        <div class="footer">
            <p>Security System • Latin's Flavors</p>
            <p>If you believe this is an error, contact support.</p>
        </div>
    </div>
</body>

</html>