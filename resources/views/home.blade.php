@extends('master')

@section('content')

<div class="home-container">

    <h1 class="home-title">Sistema de Controle de Temperatura <br> para Aquários</h1>
    <p class="home-subtitle">Acompanhe a temperatura e veja gráficos do histórico</p>

    <a href="{{ route('login') }}" class="home-login-btn">Entrar no Sistema</a>

    <div class="features-section">

        <div class="feature-card">
            <img src="{{ asset('icons/term.png') }}" alt="Símbolo de Temperatura" id="termometro_icon">
            <p>Defina a temperatura desejada</p>
        </div>

        <div class="feature-card">
            <img src="/icons/history.png" alt="Símbolo de Histórico" id="history_icon">
            <p>Veja o histórico de temperatura</p>
        </div>

        <div class="feature-card">
            <img src="/icons/tolerancy.png" alt="Símbolo de Tolerância">
            <p>Defina uma tolerância de temperatura</p>
        </div>

    </div>

</div>

<style>
    body {
        background-color: #f4f6fc;
        font-family: "Inter", sans-serif;
    }

    .home-container {
        text-align: center;
        padding: 80px 20px;
    }

    .home-title {
        font-size: 2.5rem;
        font-weight: 600;
        margin-bottom: 15px;
        color: #222;
    }

    .home-subtitle {
        font-size: 1.2rem;
        color: #555;
        margin-bottom: 35px;
    }

    .home-login-btn {
        display: inline-block;
        background-color: #91b2eb;
        color: white;
        padding: 12px 34px;
        border-radius: 8px;
        font-size: 1.1rem;
        text-decoration: none;
        transition: background 0.25s;
        user-select: none;
    }

    .home-login-btn:hover {
        background-color: #83a3dbff;
        color: white;
    }

    /* ===== FEATURE CARDS ===== */
    .features-section {
        margin-top: 60px;
        display: flex;
        justify-content: center;
        gap: 30px;
        flex-wrap: wrap;
        align-items: center;
    }

    .feature-card {
        background-color: #f8fbfd;
        border-radius: 16px;
        width: 240px;
        padding: 35px 20px;
        box-shadow: 0 0 10px rgba(0,0,0,0.05);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .feature-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    }

    .feature-card img {
        height: 90px;
        margin-bottom: 15px;
        display: block;
        margin: 0 auto 15px;
    }

    #termometro_icon {
        width: 45px;
    }

    #history_icon {
        width: 110px;
    }

    .feature-card p {
        font-size: 1rem;
        color: #444;
        margin: 0;
    }

    /* ===== RESPONSIVE RULES ===== */
    @media (max-width: 768px) {
        .home-title {
            font-size: 1.9rem;
        }

        .home-subtitle {
            font-size: 1.05rem;
        }

        .features-section {
            gap: 20px;
        }

        .feature-card {
            width: 90%;
            max-width: 300px;
        }
    }

    @media (max-width: 480px) {
        .home-container {
            padding: 60px 15px;
        }

        .home-title {
            font-size: 1.7rem;
        }
    }

</style>

@endsection