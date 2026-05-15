<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verificação - NetStock Pro</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="background-color: #0F172A; height: 100vh; display: flex; align-items: center; justify-content: center;">
    <div style="background: #1E293B; padding: 32px; border-radius: 16px; width: 380px; text-align: center; box-shadow: 0 20px 50px rgba(0,0,0,0.4);">
        <h1 style="color: white; font-size: 20px; margin-bottom: 8px;">🔐 Verificação</h1>
        <p style="color: #94A3B8; font-size: 13px; margin-bottom: 24px;">Enviamos um código de 6 dígitos para seu email.</p>

        @if($errors->any())
            <div style="background: #FEF2F2; color: #DC2626; padding: 10px; border-radius: 8px; margin-bottom: 16px; font-size: 13px;">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('2fa.verify') }}">
            @csrf
            <input type="text" name="code" maxlength="6" required
                   style="width: 100%; padding: 14px; text-align: center; font-size: 24px; letter-spacing: 12px; background: #0F172A; color: white; border: 1px solid #334155; border-radius: 8px; outline: none; box-sizing: border-box;"
                   placeholder="000000">
            
            <button type="submit"
                    style="width: 100%; margin-top: 16px; background: #10B981; color: white; padding: 12px; border-radius: 8px; border: none; font-size: 14px; font-weight: 600; cursor: pointer;">
                Verificar
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" style="margin-top: 16px;">
            @csrf
            <button type="submit" style="background: none; border: none; color: #64748B; font-size: 12px; cursor: pointer;">← Voltar ao login</button>
        </form>
    </div>
</body>
</html>