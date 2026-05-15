<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NetStock Pro</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body style="background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%); height: 100vh; display: flex; align-items: center; justify-content: center;">
    <div style="background-color: #1E293B; padding: 40px; border-radius: 16px; box-shadow: 0 25px 50px rgba(0,0,0,0.4); width: 400px; border: 1px solid #334155;">
        <div style="text-align: center; margin-bottom: 32px;">
            <h1 style="color: white; font-size: 28px; font-weight: 700; margin-bottom: 4px;">
                <span style="color: #10B981;">NetStock</span> Pro
            </h1>
            <p style="color: #94A3B8; font-size: 13px;">Gestão de Inventário & Movimentações</p>
        </div>

        @if($errors->any())
            <div style="background-color: #FEE2E2; color: #991B1B; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; border-left: 4px solid #EF4444;">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div style="margin-bottom: 20px;">
                <label style="color: #CBD5E1; display: block; margin-bottom: 6px; font-size: 13px; font-weight: 600;">USUÁRIO</label>
                <input type="text" name="email" value="{{ old('email') }}"
                       style="width: 100%; padding: 12px 16px; background-color: #0F172A; color: white; border: 1px solid #334155; border-radius: 8px; font-size: 14px; box-sizing: border-box; outline: none; transition: border-color 0.2s;"
                       placeholder="admin@admin.com" required autofocus
                       onfocus="this.style.borderColor='#10B981'" onblur="this.style.borderColor='#334155'">
            </div>
            <div style="margin-bottom: 28px;">
                <label style="color: #CBD5E1; display: block; margin-bottom: 6px; font-size: 13px; font-weight: 600;">SENHA</label>
                <input type="password" name="password"
                       style="width: 100%; padding: 12px 16px; background-color: #0F172A; color: white; border: 1px solid #334155; border-radius: 8px; font-size: 14px; box-sizing: border-box; outline: none; transition: border-color 0.2s;"
                       placeholder="········" required
                       onfocus="this.style.borderColor='#10B981'" onblur="this.style.borderColor='#334155'">
            </div>
            <button type="submit"
                    style="width: 100%; background-color: #10B981; color: white; font-weight: 600; padding: 12px; border-radius: 8px; border: none; cursor: pointer; font-size: 14px; transition: background-color 0.2s;"
                    onmouseover="this.style.backgroundColor='#059669'" 
                    onmouseout="this.style.backgroundColor='#10B981'">
                ENTRAR
            </button>
        </form>
    </div>
</body>
</html>