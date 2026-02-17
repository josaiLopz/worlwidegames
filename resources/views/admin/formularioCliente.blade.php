@extends('admin.admin')

@section('content')
<head>
<style>
    /* 🎨 Estilos planos y limpios */
    body {
        background: #f4f6f8;
        font-family: "Inter", "Segoe UI", sans-serif;
    }

    .contenedor-form {
        max-width: 600px;
        margin: 2rem auto;
        background: #ffffff;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 2rem;
    }

    .titulo {
        font-size: 1.2rem;
        font-weight: 600;
        text-align: center;
        margin-bottom: 1.5rem;
        color: #333;
    }

    label {
        display: block;
        font-size: 0.9rem;
        color: #333;
        margin-bottom: 0.3rem;
        font-weight: 500;
    }

    input[type="text"],
    input[type="email"],
    input[type="password"] {
        width: 100%;
        padding: 0.5rem 0.7rem;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 0.9rem;
        outline: none;
        transition: border-color 0.2s ease;
    }

    input:focus {
        border-color: #007bff;
    }

    .form-group {
        margin-bottom: 1rem;
    }

    .rol {
        margin-top: 0.5rem;
    }

    .rol label {
        margin-right: 1rem;
        font-weight: 400;
    }

    input[type="radio"] {
        accent-color: #007bff;
        margin-right: 0.3rem;
    }

    .botones {
        text-align: center;
        margin-top: 1.5rem;
    }

    .botones button,
    .botones a {
        display: inline-block;
        background: #007bff;
        color: #fff;
        text-decoration: none;
        padding: 0.5rem 1.2rem;
        border: none;
        border-radius: 6px;
        font-size: 0.9rem;
        cursor: pointer;
        transition: background 0.2s ease;
    }

    .botones a {
        background: #dc3545;
        margin-left: 0.5rem;
    }

    .botones button:hover {
        background: #0056b3;
    }

    .botones a:hover {
        background: #b52a37;
    }

    /* 📱 Responsive */
    @media (max-width: 600px) {
        .contenedor-form {
            margin: 1rem;
            padding: 1.2rem;
        }
        .botones button,
        .botones a {
            width: 100%;
            margin: 0.3rem 0;
        }
    }
</style>
</head>

<div class="contenedor-form">
    <div class="titulo">
        {{ isset($user->id) ? 'Editar usuario' : 'Agregar nuevo usuario' }}
    </div>

    <form action="{{ route('cliente.registrar') }}" method="post">
        @csrf
        @if(isset($user->id))
            <input type="hidden" name="user_id" value="{{ $user->id }}">
        @endif

        {{-- Nombre --}}
        <div class="form-group">
            <label for="name">Nombre</label>
            <input type="text" name="name" id="name" value="{{ old('name', $user->name ?? '') }}" required>
        </div>

        {{-- Email --}}
        <div class="form-group">
            <label for="email">Correo electrónico</label>
            <input type="email" name="email" id="email" value="{{ old('email', $user->email ?? '') }}" required>
        </div>

        {{-- Password --}}
        <div class="form-group">
            <label for="password">Contraseña</label>
            <input type="text" name="password" id="password" value="{{ old('password', $user->password ?? '') }}" required>
        </div>

        {{-- Rol --}}
        <div class="form-group">
            <label for="is_admin">Rol</label>
            <div class="rol">
                <input type="radio" name="is_admin" id="client" value="0"
                    {{ (isset($user->is_admin) && $user->is_admin == 0) ? 'checked' : '' }} required>
                <label for="client">Cliente</label>

                <input type="radio" name="is_admin" id="admin" value="1"
                    {{ (isset($user->is_admin) && $user->is_admin == 1) ? 'checked' : '' }} required>
                <label for="admin">Administrador</label>
            </div>
        </div>

        {{-- Botones --}}
        <div class="botones">
            <button type="submit">{{ isset($user->id) ? 'Actualizar' : 'Registrar' }}</button>
            <a href="{{ route('cliente.index') }}">Cancelar</a>
        </div>
    </form>
</div>
@endsection
