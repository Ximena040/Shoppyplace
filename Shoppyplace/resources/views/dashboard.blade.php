{{-- resources/views/dashboard.blade.php --}}
@extends('layouts.app')

@section('content')
<style>
    body {
        background-color: #f5f5f5;
        font-family: Arial, sans-serif;
    }
    .sidebar {
        width: 220px;
        background-color: #23316eff;
        color: white;
        position: fixed;
        top: 0;
        bottom: 0;
        padding: 20px;
    }
    .sidebar h2 {
        font-size: 20px;
        font-weight: bold;
        margin-bottom: 30px;
    }
    .sidebar a {
        display: block;
        color: white;
        text-decoration: none;
        padding: 10px 0;
        margin: 5px 0;
    }
    .sidebar a:hover {
        background-color: #23316eff;
        padding-left: 8px;
    }
    .content {
        margin-left: 240px;
        padding: 20px;
    }
    .card {
        background: white;
        border-radius: 8px;
        padding: 20px;
        margin: 10px 0;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        text-align: center;
    }
    .card h3 {
        margin: 0;
        font-size: 28px;
        color: #23316eff;
    }
    .card p {
        margin: 5px 0 0;
        font-size: 16px;
        font-weight: bold;
    }
    .cards {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }
    .chart-container {
        display: flex;
        gap: 20px;
        margin-top: 20px;
        flex-wrap: wrap;
    }
    .chart {
        background: white;
        border-radius: 8px;
        padding: 20px;
        flex: 1;
        min-width: 300px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        background: white;
        border-radius: 8px;
        overflow: hidden;
    }
    th, td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }
    th {
        background-color: #23316eff;
        color: white;
    }
</style>

<div class="sidebar">
    <h2>HomeSecurity</h2>
    <a href="{{ url('/') }}">Inicio</a>
    <a href="#">Zonas</a>
    <a href="{{ route('viviendas.index') }}">Viviendas</a>
    <a href="#">Asesores</a>
    <a href="{{ route('citas.index') }}">Agenda</a>
</div>

<div class="content">
    <h1 class="mb-4">Panel de Control</h1>

    {{-- Tarjetas de métricas --}}
    <div class="cards">
        <div class="card">
            <h3>42</h3>
            <p>Propiedades activas</p>
        </div>
        <div class="card">
            <h3>87</h3>
            <p>Clientes asesorados</p>
        </div>
        <div class="card">
            <h3>5</h3>
            <p>Citas de hoy</p>
        </div>
        <div class="card">
            <h3>29</h3>
            <p>Disponibles</p>
        </div>
    </div>

    {{-- Gráficas --}}
    <div class="chart-container">
        <div class="chart">
            <h4>Estado de propiedades</h4>
            <canvas id="pieChart"></canvas>
        </div>
        <div class="chart">
            <h4>Citas agendadas por mes</h4>
            <canvas id="barChart"></canvas>
        </div>
    </div>

    {{-- Tabla --}}
    <h3 class="mt-4">Listado de apartamentos</h3>
    <table>
        <thead>
            <tr>
                <th>Dirección</th>
                <th>Barrio</th>
                <th>Estado</th>
                <th>Asesor</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Calle 123 #45-67</td>
                <td>Chapinero</td>
                <td>Disponible</td>
                <td>Juan Gómez</td>
            </tr>
            <tr>
                <td>Carrera 15 #32-10</td>
                <td>Teusaquillo</td>
                <td>En arriendo</td>
                <td>Camilo Ruiz</td>
            </tr>
        </tbody>
    </table>
</div>

{{-- Librería de gráficas --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctxPie = document.getElementById('pieChart');
    new Chart(ctxPie, {
        type: 'pie',
        data: {
            labels: ['Disponibles', 'En arriendo', 'En negociación'],
            datasets: [{
                data: [29, 10, 3],
                backgroundColor: ['#4CAF50', '#FF9800', '#F44336']
            }]
        }
    });

    const ctxBar = document.getElementById('barChart');
    new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun'],
            datasets: [{
                label: 'Citas agendadas',
                data: [3, 5, 4, 6, 7, 8],
                backgroundColor: '#23316eff'
            }]
        },
        options: {
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>
@endsection
