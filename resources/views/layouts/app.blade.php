<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NetStock Pro - @yield('title')</title>
    <meta name="description" content="NetStock Pro - Sistema de controle de estoque e gestão financeira para provedores de internet">
    <meta name="robots" content="noindex, nofollow">
    <style>
        :root {
            --color-success: #10B981;
            --color-primary: #3B82F6;
            --color-danger: #EF4444;
            --color-warning: #F59E0B;
            --color-purple: #8B5CF6;
            --color-bg: #F1F5F9;
            --color-card: #FFFFFF;
            --color-border: #E2E8F0;
            --color-text: #1E293B;
            --color-text-muted: #64748B;
            --color-text-light: #94A3B8;
            --radius-card: 8px;
            --radius-badge: 20px;
            --spacing-xs: 4px;
            --spacing-sm: 8px;
            --spacing-md: 12px;
            --spacing-lg: 16px;
        }

        @media (max-width: 768px) {
            #menuBtn {
                display: block !important;
            }

            #sidebar {
                display: none !important;
                position: fixed !important;
                z-index: 50 !important;
                height: 100vh !important;
                top: 0 !important;
                left: 0 !important;
            }

            #sidebar.open {
                display: flex !important;
            }

            #overlay {
                display: none !important;
            }

            #overlay.show {
                display: block !important;
            }

            main {
                margin-left: 0 !important;
            }
        }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body style="background-color: #f3f4f6; margin: 0;">
    <div style="display: flex; min-height: 100vh;">
        <!-- Botão Mobile -->
        <button onclick="document.getElementById('sidebar').classList.toggle('open'); document.getElementById('overlay').classList.toggle('show');"
            style="display: none; position: fixed; top: 12px; left: 12px; z-index: 100; background: #111827; color: white; border: none; padding: 10px 14px; border-radius: 8px; cursor: pointer; font-size: 20px;"
            id="menuBtn">
            ☰
        </button>

        <aside id="sidebar" style="width: 240px; background-color: #111820; color: white; display: flex; flex-direction: column; height: 100vh; position: fixed; left: 0; #111820: 0;">
            <div style="padding: 20px; border-bottom: 1px solid #374151;">
                <h1 style="font-size: 20px; font-weight: bold; color: white; margin: 0;">NetStock <span style="color: #10b981;">Pro</span></h1>
                <p style="font-size: 10px; color: #9ca3af; margin: 2px 0 0 0; letter-spacing: 1px;">CONTROLE DE MATERIAIS</p>
            </div>
            <nav style="flex: 1; padding: 16px; overflow-y: auto;">
                <a href="{{ route('dashboard') }}" style="display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 8px; text-decoration: none; color: {{ request()->routeIs('dashboard') ? 'white' : '#9ca3af' }}; background-color: {{ request()->routeIs('dashboard') ? '#1f2937' : 'transparent' }}; margin-bottom: 2px; font-size: 14px; transition: all 0.2s;">
                    <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="7" height="7" />
                        <rect x="14" y="3" width="7" height="7" />
                        <rect x="14" y="14" width="7" height="7" />
                        <rect x="3" y="14" width="7" height="7" />
                    </svg>
                    Dashboard
                </a>
                <a href="{{ route('products.index') }}" style="display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 8px; text-decoration: none; color: {{ request()->routeIs('products.*') ? 'white' : '#9ca3af' }}; background-color: {{ request()->routeIs('products.*') ? '#1f2937' : 'transparent' }}; margin-bottom: 2px; font-size: 14px; transition: all 0.2s;">
                    <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                    </svg>
                    Produtos
                </a>
                <a href="{{ route('movements.index') }}" style="display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 8px; text-decoration: none; color: {{ request()->routeIs('movements.*') ? 'white' : '#9ca3af' }}; background-color: {{ request()->routeIs('movements.*') ? '#1f2937' : 'transparent' }}; margin-bottom: 2px; font-size: 14px; transition: all 0.2s;">
                    <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="17 1 21 5 17 9" />
                        <path d="M3 11V9a4 4 0 0 1 4-4h14" />
                        <polyline points="7 23 3 19 7 15" />
                        <path d="M21 13v2a4 4 0 0 1-4 4H3" />
                    </svg>
                    Movimentações
                </a>

                @if(auth()->user()->role === 'admin')
                <a href="{{ route('reports.index') }}" style="display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 8px; text-decoration: none; color: {{ request()->routeIs('reports.*') ? 'white' : '#9ca3af' }}; background-color: {{ request()->routeIs('reports.*') ? '#1f2937' : 'transparent' }}; margin-bottom: 2px; font-size: 14px; transition: all 0.2s;">
                    <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="20" x2="18" y2="10" />
                        <line x1="12" y1="20" x2="12" y2="4" />
                        <line x1="6" y1="20" x2="6" y2="14" />
                    </svg>
                    Relatórios
                </a>
                <a href="{{ route('revenues.index') }}" style="display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 8px; text-decoration: none; color: {{ request()->routeIs('revenues.*') ? 'white' : '#9ca3af' }}; background-color: {{ request()->routeIs('revenues.*') ? '#1f2937' : 'transparent' }}; margin-bottom: 2px; font-size: 14px; transition: all 0.2s;">
                    <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="12" y1="1" x2="12" y2="23" />
                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                    </svg>
                    Receitas
                </a>
                <a href="{{ route('expenses.index') }}" style="display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 8px; text-decoration: none; color: {{ request()->routeIs('expenses.*') ? 'white' : '#9ca3af' }}; background-color: {{ request()->routeIs('expenses.*') ? '#1f2937' : 'transparent' }}; margin-bottom: 2px; font-size: 14px; transition: all 0.2s;">
                    <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="12" y1="1" x2="12" y2="23" />
                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                        <line x1="6" y1="11" x2="18" y2="11" />
                    </svg>
                    Despesas
                </a>
                <a href="{{ route('users.index') }}" style="display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 8px; text-decoration: none; color: {{ request()->routeIs('users.*') ? 'white' : '#9ca3af' }}; background-color: {{ request()->routeIs('users.*') ? '#1f2937' : 'transparent' }}; margin-bottom: 2px; font-size: 14px; transition: all 0.2s;">
                    <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                    </svg>
                    Usuários
                </a>
                <a href="{{ route('audits.index') }}" style="display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 8px; text-decoration: none; color: {{ request()->routeIs('audits.*') ? 'white' : '#9ca3af' }}; background-color: {{ request()->routeIs('audits.*') ? '#1f2937' : 'transparent' }}; margin-bottom: 2px; font-size: 14px; transition: all 0.2s;">
                    <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                    </svg>
                    Auditoria
                </a>
                <a href="{{ route('backup.download') }}" style="display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 8px; text-decoration: none; color: #9ca3af; margin-bottom: 2px; font-size: 14px; transition: all 0.2s;" onmouseover="this.style.color='white'; this.style.backgroundColor='#1f2937';" onmouseout="this.style.color='#9ca3af'; this.style.backgroundColor='transparent';">
                    <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                        <polyline points="7 10 12 15 17 10" />
                        <line x1="12" y1="15" x2="12" y2="3" />
                    </svg>
                    Backup
                </a>
                <a href="{{ route('equipment-holds.index') }}" style="display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 8px; text-decoration: none; color: {{ request()->routeIs('equipment-holds.*') ? 'white' : '#9ca3af' }}; background-color: {{ request()->routeIs('equipment-holds.*') ? '#1f2937' : 'transparent' }}; margin-bottom: 2px; font-size: 14px; transition: all 0.2s;">
                    <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="2" y="3" width="20" height="16" rx="2" ry="2" />
                        <line x1="8" y1="21" x2="16" y2="21" />
                        <line x1="12" y1="17" x2="12" y2="21" />
                    </svg>
                    Equipamentos
                </a>
                @endif
            </nav>
            <div style="padding: 16px; border-top: 1px solid #374151; background-color: #0f172a;">
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                    <div style="width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg, #10B981, #059669); display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: 700; color: white; flex-shrink: 0;">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div style="flex: 1; min-width: 0;">
                        <p style="font-size: 13px; font-weight: 600; color: white; margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ auth()->user()->name }}</p>
                        <p style="font-size: 11px; color: #9ca3af; margin: 1px 0 0 0;">
                            @if(auth()->user()->role === 'admin')
                            <span style="color: #a78bfa;">●</span> Administrador
                            @else
                            <span style="color: #60a5fa;">●</span> Técnico
                            @endif
                        </p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        style="width: 100%; padding: 8px 12px; background-color: #1f2937; border: 1px solid #374151; border-radius: 8px; color: #f87171; font-size: 12px; font-weight: 500; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px; transition: all 0.15s;"
                        onmouseover="this.style.backgroundColor='#dc2626'; this.style.color='white'; this.style.borderColor='#dc2626';"
                        onmouseout="this.style.backgroundColor='#1f2937'; this.style.color='#f87171'; this.style.borderColor='#374151';">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            <polyline points="16 17 21 12 16 7" />
                            <line x1="21" y1="12" x2="9" y2="12" />
                        </svg>
                        Sair
                    </button>
                </form>
            </div>

        </aside>

        <!-- Overlay para fechar menu no mobile -->
        <div id="overlay" onclick="document.getElementById('sidebar').classList.remove('open'); this.classList.remove('show');"
            style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 40;">
        </div>

        <main style="flex: 1; overflow: auto; margin-left: 240px; background: #0D1117;">
            @if(session('success'))
            <div id="toast-success" style="background-color: #10b981; color: white; padding: 12px 20px; font-size: 14px; animation: fadeIn 0.3s ease;">✓ {{ session('success') }}</div>
            @endif
            @if(session('error'))
            <div id="toast-error" style="background-color: #ef4444; color: white; padding: 12px 20px; font-size: 14px; animation: fadeIn 0.3s ease;">⚠️ {{ session('error') }}</div>
            @endif
            <style>
                @keyframes fadeIn {
                    from {
                        opacity: 0;
                    }

                    to {
                        opacity: 1;
                    }
                }

                @keyframes fadeOut {
                    from {
                        opacity: 1;
                    }

                    to {
                        opacity: 0;
                    }
                }
            </style>
            <script>
                setTimeout(function() {
                    var toastSuccess = document.getElementById('toast-success');
                    var toastError = document.getElementById('toast-error');
                    [toastSuccess, toastError].forEach(function(toast) {
                        if (toast) {
                            toast.style.animation = 'fadeOut 0.5s ease forwards';
                        }
                    });
                    setTimeout(function() {
                        if (toastSuccess) toastSuccess.remove();
                        if (toastError) toastError.remove();
                    }, 500);
                }, 5000);
            </script>


            @yield('content')
        </main>

    </div>
</body>

</html>