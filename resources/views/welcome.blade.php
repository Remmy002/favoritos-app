<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MisFavoritos</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="min-height: 100vh; background-color: #f3f4f6; display: flex; flex-direction: column; align-items: center; justify-content: center; font-family: sans-serif;">

    <div style="text-align: center; margin-bottom: 40px;">
        <p style="font-size: 48px; margin-bottom: 8px;">🔖</p>
        <h1 style="font-size: 32px; font-weight: 800; color: #4f46e5; margin-bottom: 8px;">MisFavoritos</h1>
        <p style="color: #6b7280; font-size: 16px;">Guarda y organiza tus sitios web favoritos</p>
    </div>

    <div style="display: flex; gap: 16px;">
        <a href="{{ route('login') }}"
           style="background-color: #4f46e5; color: white; padding: 12px 32px; border-radius: 8px; font-size: 15px; font-weight: 600; text-decoration: none;">
            Iniciar sesión
        </a>
        <a href="{{ route('register') }}"
           style="background-color: white; color: #4f46e5; padding: 12px 32px; border-radius: 8px; font-size: 15px; font-weight: 600; text-decoration: none; border: 2px solid #4f46e5;">
            Registrarse
        </a>
    </div>

</body>
</html>