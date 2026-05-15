<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Página não encontrada - NetStock Pro</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="background: #0D1117; height: 100vh; display: flex; align-items: center; justify-content: center; font-family: sans-serif;">
    <div style="text-align: center; color: #F0F6FC;">
        <div style="font-size: 60px; margin-bottom: 16px;">🔍</div>
        <h1 style="font-size: 22px; font-weight: 600; margin: 0 0 8px 0;">Página não encontrada</h1>
        <p style="font-size: 13px; color: #8B949E; margin: 0 0 24px 0;">O link que você acessou não existe ou foi removido.</p>
        <a href="{{ url('/dashboard') }}" style="background: #58A6FF; color: white; padding: 10px 24px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 600;">Voltar ao Dashboard</a>
    </div>
</body>
</html>