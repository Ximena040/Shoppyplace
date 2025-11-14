@extends('layouts.app')

@section('title', 'Apartamento - Torres de Salitre')

@section('content')
    <style>
        body {
            background-color: #f9f9f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* ===== NAVBAR ESTILOS ===== */
        nav {
            background-color: #1a2452;
            padding: 15px 0;
            text-align: center;
        }

        nav a {
            color: white;
            font-weight: bold;
            margin: 0 20px;
            text-decoration: none;
            font-size: 16px;
        }

        nav a:hover {
            color: #f0c040;
            text-decoration: underline;
        }

        /* ===== CONTENIDO PRINCIPAL ===== */
        .container {
            margin-top: 50px;
        }

        h2 {
            color: #2c3e50;
            font-weight: bold;
            margin-bottom: 30px;
        }

        .carousel-inner img {
            height: 400px;
            object-fit: cover;
        }

        p.descripcion {
            font-size: 1.1rem;
            margin: 20px auto;
            max-width: 800px;
            color: #444444; /* Descripción con tono oscuro pero suave */
        }

        /* ===== BOTONES ===== */
        .btn-back, .btn-cita {
            background-color: #1a2452;
            color: #fff;
            font-weight: bold;
            border-radius: 8px;
            padding: 10px 20px;
            text-decoration: none;
            margin: 10px;
        }

        .btn-back:hover, .btn-cita:hover {
            background-color: rgba(20, 100, 190, 1);
        }

        /* ===== FOOTER ESTILOS ===== */
        footer {
            background-color: #1a2452;
            color: #bbbbbb;
            text-align: center;
            padding: 30px 0;
            margin-top: 60px;
            font-size: 14px;
        }

        footer a {
            color: #bbbbbb;
            margin: 0 10px;
            text-decoration: none;
        }

        footer a:hover {
            color: white;
            text-decoration: underline;
        }
    </style>

    <!-- Contenido -->
    <div class="container text-center">
        <h2>Torres de Salitre – Salitre Occidental</h2>

        <!-- Carrusel -->
        <div id="carruselApartamento1" class="carousel slide mb-4" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="{{ asset('images/torre1.png') }}" class="d-block w-100 rounded" alt="Foto 1">
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('images/torre2.png') }}" class="d-block w-100 rounded" alt="Foto 2">
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('images/torre3.png') }}" class="d-block w-100 rounded" alt="Foto 3">
                </div>
            </div>
            <!-- Controles -->
            <button class="carousel-control-prev" type="button" data-bs-target="#carruselApartamento1" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carruselApartamento1" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>

        <!-- Descripción -->
        <p class="descripcion">
            Apartamento de 85 m², 3 habitaciones, 2 baños, cocina integral y parqueadero cubierto. 
            Ubicado en zona residencial tranquila, con acceso rápido a la Av. 68 y al centro comercial Gran Estación. 
            Conjunto cerrado con vigilancia 24/7, salón social y zonas verdes.
        </p>

        <!-- Botones -->
        <div>
            <a href="{{ route('home') }}" class="btn btn-back">Atrás</a>
            <a href="{{ route('citas.create') }}" class="btn btn-cita">Agendar Cita</a>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>Síguenos en redes</p>
        <div>
            <a href="#">Facebook</a> |
            <a href="#">Instagram</a> |
            <a href="#">YouTube</a>
        </div>
        <p>© 2025 HomeSecurity | Contacto: 312 389 1562</p>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@endsection
