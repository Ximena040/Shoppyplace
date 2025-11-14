<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>HomeSegurity - Inicio</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
        }

        .navbar {
            background-color: #2c3e50;
        }

        .navbar .nav-link {
            color: #ecf0f1 !important;
            font-weight: bold;
        }

        .navbar .nav-link:hover {
            color: #f39c12 !important;
        }

        .hero {
            background-color: #ecf0f1;
            padding: 60px 20px;
            text-align: center;
        }

        .hero h2 {
            font-size: 2.5rem;
            font-weight: bold;
        }

        .hero p {
            color: #555;
        }

        .apartamento {
            padding: 60px 20px;
            text-align: center;
        }

        .apartamento img {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        footer {
            background-color: #2c3e50;
            color: #ecf0f1;
            padding: 20px 0;
            text-align: center;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand text-white" href="/">Inicio</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon text-white"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/about">¿Quiénes somos?</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/contact">Contacto</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/dashboard">Dashboard</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<section class="hero">
    <h2>Bienvenido a <strong>HomeSegurity</strong></h2>
    <p>Encuentra el apartamento ideal en las mejores zonas seguras de la ciudad.</p>
    <img src="https://i.imgur.com/E9ZzTwp.png" alt="Logo" style="height: 100px;">
</section>

<section class="apartamento">
    <h3 class="mb-4">Nuestros Apartamentos Destacados</h3>
    <img src="https://images.unsplash.com/photo-1572120360610-d971b9b78830?auto=format&fit=crop&w=800&q=60" alt="Apartamento">
    <p class="mt-3">Apartamento en Chapinero - 90m<sup>2</sup> - $380M</p>
</section>

<footer>
    &copy; {{ date('Y') }} HomeSegurity. Todos los derechos reservados.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
