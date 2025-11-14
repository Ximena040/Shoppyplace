{{-- resources/views/about.blade.php --}}
@extends('layouts.app')

@section('content')
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f9f9f9;
        margin: 0;
        padding: 0;
    }

    /* Navbar */
    .navbar {
        background-color: #23316eff; /* Azul elegante */
    }
    .navbar-brand {
        font-weight: bold;
        font-size: 20px;
    }
    .nav-link {
        color: white !important;
        font-weight: 500;
        margin: 0 10px;
    }
    .nav-link.active, .nav-link:hover {
        color: #FFD700 !important; /* Dorado */
    }

    /* Sección ¿Quiénes Somos? */
    .about-section {
        position: relative;
        background-color: #fff;
        padding: 60px 20px;
        text-align: center;
        overflow: hidden;
    }
    .about-section h2 {
        color: #23316eff;
        font-size: 32px;
        margin-bottom: 20px;
    }
    .about-section p {
        max-width: 800px;
        margin: 10px auto;
        font-size: 1.1rem;
        text-align: justify;
        color: #444;
        line-height: 1.6;
    }
    .about-section img.logo {
        max-height: 120px;
        margin-bottom: 20px;
    }

    /* GIFs decorativos */
    .floating-gif {
        position: absolute;
        width: 160px;       /* más ancho */
        height: 250px;      /* mantiene la altura */
        object-fit: cover;  /* recorta sin deformar */
        border-radius: 10px;
        z-index: 1;
        opacity: 0.9;
        animation: float 6s ease-in-out infinite;
    }
    .gif-left {
        top: 20%;
        left: 2%;
    }
    .gif-right {
        bottom: 20%;
        right: 2%;
    }
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
        100% { transform: translateY(0px); }
    }

    /* Footer */
    footer {
        background-color: #23316eff;
        color: white;
        text-align: center;
        padding: 20px;
        margin-top: 50px;
    }
</style>

<div class="container-fluid p-0">

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark px-4">
        <a class="navbar-brand" href="#">HomeSecurity</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a href="{{ url('/') }}" class="nav-link">Inicio</a></li>
                <li class="nav-item"><a href="{{ url('/about') }}" class="nav-link active">¿Quiénes somos?</a></li>
                <li class="nav-item"><a href="{{ url('/dashboard') }}" class="nav-link">Dashboard</a></li>
            </ul>
        </div>
    </nav>

    {{-- Sección ¿Quiénes Somos? --}}
    <section class="about-section">
        <!-- Logo -->
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="logo">

        <!-- GIF flotante izquierdo -->
        <img src="{{ asset('images/gif1.gif') }}" alt="Decoración" class="floating-gif gif-left">

        <!-- GIF flotante derecho -->
        <img src="{{ asset('images/gif2.gif') }}" alt="Decoración" class="floating-gif gif-right">

        <h2 class="fw-bold">¿Quiénes Somos?</h2>
        <p>
            En <strong>HomeSecurity</strong> somos una plataforma especializada en el acompañamiento y 
            asesoría para personas que buscan un apartamento ideal para vivir, sin preocuparse 
            por procesos de compra o venta. Nuestro enfoque está en ofrecer opciones de vivienda 
            asequibles, funcionales y de excelente calidad, ubicadas en zonas estratégicas de la ciudad. 
        </p>
        <p>
            Nos comprometemos a brindarte una experiencia segura, confiable y personalizada, 
            facilitando el acceso a apartamentos bien ubicados, cómodos y con características 
            que se ajustan a tus necesidades, estilo de vida y presupuesto.
        </p>
    </section>

    {{-- Footer --}}
    <footer>
        <p>© 2025 HomeSecurity | Todos los derechos reservados</p>
    </footer>
</div>
@endsection
