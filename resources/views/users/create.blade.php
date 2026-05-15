@extends('layouts.app')

@section('title', 'Novo Usuário')

@section('content')
<div style="background: #0D1117; min-height: 100vh; max-width: 560px; padding: 20px 24px;">

    <div style="margin-bottom: 20px;">
        <h2 style="font-size: 22px; font-weight: 700; color: #F0F6FC; margin: 0;">Novo Usuário</h2>
        <p style="font-size: 13px; color: #8B949E; margin: 2px 0 0 0;">Cadastre um novo acesso ao sistema</p>
    </div>

    @if($errors->any())
    <div style="background: #7F1D1D; color: #FCA5A5; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-size: 13px;">
        @foreach($errors->all() as $error)
        <p style="margin: 0;">{{ $error }}</p>
        @endforeach
    </div>
    @endif

    <form action="{{ route('users.store') }}" method="POST" onsubmit="var btn = this.querySelector('button[type=submit]'); btn.disabled = true; btn.innerHTML = '⏳ Salvando...';" style="background: #1A1F2E; border-radius: 12px; border: 1px solid #2D3548; padding: 24px;">
        @csrf

        <div style="margin-bottom: 16px;">
            <label style="display: block; font-size: 12px; font-weight: 600; color: #8B949E; margin-bottom: 4px;">Nome</label>
            <input type="text" name="name" value="{{ old('name') }}" required
                style="width: 100%; padding: 10px 12px; background: #0D1117; border: 1px solid #2D3548; border-radius: 8px; font-size: 13px; color: #F0F6FC; outline: none; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 16px;">
            <label style="display: block; font-size: 12px; font-weight: 600; color: #8B949E; margin-bottom: 4px;">Login (email)</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                style="width: 100%; padding: 10px 12px; background: #0D1117; border: 1px solid #2D3548; border-radius: 8px; font-size: 13px; color: #F0F6FC; outline: none; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 16px;">
            <label style="display: block; font-size: 12px; font-weight: 600; color: #8B949E; margin-bottom: 4px;">Senha</label>
            <input type="password" name="password" required minlength="6"
                style="width: 100%; padding: 10px 12px; background: #0D1117; border: 1px solid #2D3548; border-radius: 8px; font-size: 13px; color: #F0F6FC; outline: none; box-sizing: border-box;"
                placeholder="Mínimo 6 caracteres">
        </div>

        <div style="margin-bottom: 24px;">
            <label style="display: block; font-size: 12px; font-weight: 600; color: #8B949E; margin-bottom: 4px;">Nível de Acesso</label>
            <select name="role" required
                style="width: 100%; padding: 10px 12px; background: #0D1117; border: 1px solid #2D3548; border-radius: 8px; font-size: 13px; color: #F0F6FC; outline: none; box-sizing: border-box;">
                <option value="admin">Master — Acesso total</option>
                <option value="operator">Técnico — Registra movimentações</option>
            </select>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn-success">Criar Usuário</button>
            <a href="{{ route('users.index') }}"
                style="background-color: #374151; color: #D1D5DB; padding: 10px 24px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 500;">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection