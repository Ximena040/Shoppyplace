@extends('layouts.app')

@section('content')
<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background-color: #f9f9f9;
        color: #333;
    }

    /* NAVBAR */
    nav {
        background-color: #23316eff; 
        padding: 15px;
        text-align: center;
    }

    nav a {
        color: white;
        text-decoration: none;
        margin: 0 20px;
        font-weight: bold;
        font-size: 14px;
    }

    nav a:hover {
        color: #FFD700; 
    }

    header {
        background-color: #fff;
        text-align: center;
        padding: 50px 20px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    header h1 {
        font-size: 36px;
        margin-bottom: 10px;
        color: #222;
    }
    header p {
        font-size: 18px;
        color: #555;
    }
    .logo {
        margin: 20px auto;
        display: block;
        width: 160px;
    }

    section {
        padding: 50px 20px;
        text-align: center;
    }
    h2 {
        font-size: 24px;
        margin-bottom: 20px;
        color: #23316eff;
    }

    /* Tarjetas */
    .projects {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 20px;
    }
    .project-card {
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        max-width: 300px;
        overflow: hidden;
        transition: transform 0.2s;
    }
    .project-card:hover {
        transform: translateY(-5px);
    }
    .project-card img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }
    .project-info {
        padding: 15px;
    }

    /* Botón */
    .btn-vermas {
        display: inline-block;
        margin-top: 10px;
        padding: 10px 20px;
        background-color: #23316eff;
        color: white;
        border-radius: 5px;
        font-weight: bold;
        text-decoration: none;
        transition: background 0.3s;
    }
    .btn-vermas:hover {
        background-color: #1a2452;
    }

    /* Resaltado */
    .highlight {
        background-color: transparent;
        color: red;
        font-weight: bold;
    }

    /* Buscador */
    .search-container {
        margin: 20px auto;
        text-align: center;
    }
    .search-container input {
        padding: 10px;
        width: 300px;
        border: 2px solid #23316eff;
        border-radius: 5px;
        font-size: 14px;
    }

    footer {
        background-color: #23316eff;
        color: white;
        text-align: center;
        padding: 20px;
        margin-top: 40px;
    }
    footer a {
        color: white;
        margin: 0 10px;
        text-decoration: none;
    }
</style>

<header>
    <h1>Bienvenido a HomeSecurity</h1>
    <p>Encuentra el apartamento ideal para ti en las mejores zonas seguras de la ciudad.</p>
    <img src="{{ asset('images/logo.png') }}" alt="Logo" class="logo">
</header>

<!-- 🔎 Buscador -->
<div class="search-container">
    <input type="text" id="searchInput" placeholder="Buscar apartamento...">
</div>

<section>
    <h2>Proyectos en curso</h2>
    <div class="projects" id="projectsContainer">
        <div class="project-card">
            <img src="{{ asset('images/apto1.webp') }}" alt="Proyecto 1">
            <div class="project-info">
                <h4>Torres de Salitre – Salitre Occidental</h4>
                <p>Apartamento de 85 m², 3 habitaciones, 2 baños, cocina integral...</p>
                <a href="{{ route('apartamento1') }}" class="btn btn-primary">Ver más</a>
            </div>
        </div>
        <div class="project-card">
            <img src="{{ asset('images/apto2.jpg') }}" alt="Proyecto 2">
            <div class="project-info">
                <h4>Lofts de Chapinero Alto – Chapinero</h4>
                <p>Moderno loft de 55 m² tipo estudio, con acabados de lujo, cocina abierta...</p>
                <a href="{{ route('apartamento2') }}" class="btn btn-primary">Ver más</a>
            </div>
        </div>

        <!-- Kennedy -->
        <div class="project-card">
            <img src="{{ asset('images/aptocentro.png') }}" alt="Kennedy verde">
            <div class="project-info">
                <h4>Altamira Cedritos – Cedritos</h4>
                <p>Apartamento de 92 m², 3 habitaciones, 2 baños, sala comedor con chimenea...</p>
                <a href="{{ route('apartamento3') }}" class="btn btn-primary">Ver más</a>
            </div>
        </div>

        <div class="project-card">
            <img src="{{ asset('images/aptofamiliar.png') }}" alt="Kennedy Central">
            <div class="project-info">
                <h4>Residencial Hayuelos Park – Fontibón</h4>
                <p>Apartamento de 70 m², 2 habitaciones, 2 baños, sala comedor...</p>
                <a href="{{ route('apartamento4') }}" class="btn btn-primary">Ver más</a>
            </div>
        </div>

        <!-- Chapinero -->
        <div class="project-card">
            <img src="{{ asset('images/aptovista.png') }}" alt="Lofts de Chapinero">
            <div class="project-info">
                <h4>Mirador de Rosales – Rosales / Chapinero</h4>
                <p>Apartamento de lujo de 120 m², 3 habitaciones, 3 baños, sala amplia con chimenea...</p>
                <a href="{{ route('apartamento5') }}" class="btn btn-primary">Ver más</a>
            </div>
        </div>

        <div class="project-card">
            <img src="{{ asset('images/aptoparque.png') }}" alt="Torres del parque">
            <div class="project-info">
                <h4>Parques de Kennedy – Kennedy Central</h4>
                <p>Apartamento de 68 m², 3 habitaciones, 2 baños, cocina integral...</p>
                <a href="{{ route('apartamento6') }}" class="btn btn-primary">Ver más</a>
            </div>
        </div>

        <!-- Salitre -->
        <div class="project-card">
            <img src="{{ asset('images/salitreurbano.png') }}" alt="Salitre Urbano">
            <div class="project-info">
                <h4>Metropolitan Salitre Plaza – Salitre</h4>
                <p>Apartamento de 100 m², 3 habitaciones, 3 baños, sala comedor...</p>
                <a href="{{ route('apartamento7') }}" class="btn btn-primary">Ver más</a>
            </div>
        </div>

        <div class="project-card">
            <img src="{{ asset('images/aptosalitre.png') }}" alt="Parques del salitre">
            <div class="project-info">
                <h4>Bosques de La Cabrera – Zona T / Chicó</h4>
                <p>Apartamento de 140 m², 3 habitaciones, 4 baños, sala comedor, estudio...</p>
                <a href="{{ route('apartamento8') }}" class="btn btn-primary">Ver más</a>
            </div>
        </div>
    </div>
</section>

<footer>
    <p>Síguenos en redes</p>
    <a href="#">Facebook</a> |
    <a href="#">Instagram</a> |
    <a href="#">YouTube</a>
    <p>© 2025 HomeSecurity | Contacto: 312 389 1562</p>
</footer>

<script>
    const searchInput = document.getElementById("searchInput");
    const projectCards = document.querySelectorAll(".project-card");

    searchInput.addEventListener("input", function () {
        let filter = searchInput.value.toLowerCase();

        projectCards.forEach(card => {
            let titleElement = card.querySelector("h4");
            let title = titleElement.textContent.toLowerCase();

            // Restaurar texto original antes de aplicar highlight
            titleElement.innerHTML = titleElement.textContent;

            if (filter === "") {
                card.style.display = "block";
            } else if (title.includes(filter)) {
                card.style.display = "block";

                // Resaltar coincidencia en rojo
                let regex = new RegExp(`(${filter})`, "gi");
                titleElement.innerHTML = titleElement.textContent.replace(regex, "<span class='highlight'>$1</span>");
            } else {
                card.style.display = "none";
            }
        });
    });
</script>
@endsection