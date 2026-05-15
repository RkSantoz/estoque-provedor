@extends('layouts.app')

@section('title', 'Usuários')

@section('content')
<div style="background: #0D1117; min-height: 100vh;">

    <!-- TOP BAR -->
    <div style="background: #1A1F2E; border: 1px solid #2D3548; border-radius: 10px; padding: 16px 24px; display: flex; justify-content: space-between; align-items: center; margin: 16px 20px 0 20px;">
        <div style="display: flex; align-items: center; gap: 14px;">
            <div style="width: 36px; height: 36px; background: #58A6FF; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 16px;">👥</div>
            <div>
                <h2 style="font-size: 18px; font-weight: 600; color: #F0F6FC; margin: 0;">Usuários</h2>
                <p style="font-size: 12px; color: #8B949E; margin: 0;">Gerencie quem tem acesso ao sistema</p>
            </div>
        </div>
        <a href="{{ route('users.create') }}" class="btn-primary">+ Novo Usuário</a>
    </div>

    <div style="padding: 20px 24px;">

        <!-- INFO NÍVEIS -->
        <div style="background: #1A1F2E; border: 1px solid #2D3548; border-radius: 10px; padding: 12px 16px; margin-bottom: 16px; display: flex; gap: 20px; flex-wrap: wrap;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <span style="background: #58A6FF; color: white; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 700;">MASTER</span>
                <span style="font-size: 12px; color: #8B949E;">Acesso total</span>
            </div>
            <div style="display: flex; align-items: center; gap: 8px;">
                <span style="background: #6B7280; color: white; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 700;">TÉCNICO</span>
                <span style="font-size: 12px; color: #8B949E;">Registra movimentações</span>
            </div>
        </div>

        <!-- TABELA -->
        <div style="background: #1A1F2E; border-radius: 10px; border: 1px solid #2D3548; overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background-color: #161B22; border-bottom: 1px solid #2D3548;">
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #8B949E; text-transform: uppercase;">Nome</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #8B949E; text-transform: uppercase;">Login</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #8B949E; text-transform: uppercase;">Nível</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #8B949E; text-transform: uppercase;">Criado Em</th>
                        <th style="padding: 12px 16px; text-align: center; font-size: 11px; font-weight: 600; color: #8B949E; text-transform: uppercase;">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr style="border-bottom: 1px solid #21262D;"
                        onmouseover="this.style.backgroundColor='#161B22'" onmouseout="this.style.backgroundColor='transparent'">
                        <td style="padding: 12px 16px; font-size: 13px; font-weight: 500; color: #F0F6FC;">{{ $user->name }}</td>
                        <td style="padding: 12px 16px; font-size: 13px; color: #8B949E;">{{ $user->email }}</td>
                        <td style="padding: 12px 16px;">
                            @if($user->role === 'admin')
                            <span style="padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; background: #58A6FF; color: white;">Master</span>
                            @else
                            <span style="padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; background: #374151; color: #D1D5DB;">Técnico</span>
                            @endif
                        </td>
                        <td style="padding: 12px 16px; font-size: 13px; color: #8B949E;">{{ $user->created_at->format('d/m/Y') }}</td>
                        <td style="padding: 12px 16px;">
                            <div style="display: flex; gap: 6px; justify-content: center;">
                                <a href="{{ route('users.edit', $user->id) }}"
                                    style="display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 8px; border: 1px solid #2D3548; color: #8B949E;">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                    </svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="padding: 40px; text-align: center; color: #8B949E; font-size: 14px;">Nenhum usuário cadastrado</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection