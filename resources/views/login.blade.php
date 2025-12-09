@extends('master')

@section('content')

<div class="login-container">
    <h2 class="login-title">Sistema de Controle de Temperatura<br>para Aquários</h2>
    <p class="login-subtitle">Entre para acessar o monitoramento do aquário</p>

    @error('error')
        <span class="error-text">{{ $message }}</span>
    @enderror

    <form action="{{route('login.store')}}" method="POST" class="login-form">
        @csrf
        
        <input type="text" name="email" placeholder="Email">
        @error('email')
            <span class="error-text">{{ $message }}<br></span>
        @enderror

        <input type="password" name="password" placeholder="Senha">
        @error('password')
            <span class="error-text">{{ $message }}<br></span>
        @enderror

        <button type="submit" class="login-btn">Entrar</button>
        <a href="{{ route('home') }}" class="home-btn">Voltar para Tela Inicial</a>

    </form>
</div>

<style>
    .login-container {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        background: #f4f6fc;
        padding: 20px;
    }

    /* Title */
    .login-title {
        font-size: 2.5rem;
        text-align: center;
        font-weight: 600;
        margin-bottom: 15px;
    }

    /* Subtitle */
    .login-subtitle {
        text-align: center;
        font-size: 1.2rem;
        color: #555;
        margin-bottom: 35px;
    }

    /* Form area */
    .login-form {
        width: 100%;
        max-width: 380px;
    }

    /* Inputs */
    .login-form input[type="text"],
    .login-form input[type="password"] {
        background: #ffffff;
        border: none;
        border-radius: 12px;
        padding: 12px 16px;
        margin-bottom: 15px;
        width: 100%;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        font-size: 0.95rem;
    }

    /* Login button */
    .login-btn {
        width: 50%;
        background: #91b2eb;
        border: none;
        padding: 12px;
        margin-top: 50px;
        border-radius: 10px;
        color: white;
        font-size: 1rem;
        font-weight: 500;
        transition: 0.2s ease-in-out;
        display: block;
        margin-left: auto;
        margin-right: auto;
    }

    .login-btn:hover {
        background: #83a3dbff;
    }

    .home-btn {
        width: 70%;
        background: #f4f6fc;
        border: 1px solid black;
        padding: 12px;
        margin-top: 25px;
        border-radius: 10px;
        color: black;
        font-size: 1rem;
        font-weight: 500;
        transition: 0.2s ease-in-out;
        display: block;
        margin-left: auto;
        margin-right: auto;
        text-align: center;
        text-decoration: none;
    }

    .home-btn:hover {
        background: #dddde2ff;
    }

    /* Error messages */
    .error-text {
        color: red;
        font-size: 0.85rem;
        margin-left: 5px;
    }

    input::placeholder {
        opacity: 1; /* Required for Firefox */
        color: #555;
    }

    /* Mobile responsiveness */
    @media (max-width: 500px) {
        .login-title {
            font-size: 1.5rem;
        }
        .login-subtitle {
            font-size: 0.9rem;
        }
    }
</style>

@endsection
