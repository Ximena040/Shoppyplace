<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Usuario</title>
</head>
<body class="container py5">
    <h1>Registrar</h1>

    {{-- Mensaje de éxito --}}
    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    {{-- Errores --}}
    @if($errors->any())
        <div style="color: red;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('users.store') }}" method="POST">
        @csrf

        <div class ="container-from">
            <div class="container-text">
        <label for="name">Nombre:</label><br>
        <input type="text" name="name" value="{{ old('name') }}"><br><br>

        <label for="email">Correo:</label><br>
        <input type="email" name="email" value="{{ old('email') }}"><br><br>

        <label for="password">Contraseña:</label><br>
        <input type="password" name="password"><br><br>

        <label for="role">Rol:</label><br>
        <select name="role">
            <option value="usuario" {{ old('role') == 'usuario' ? 'selected' : '' }}>Usuario</option>
            <option value="vendedor" {{ old('role') == 'vendedor' ? 'selected' : '' }}>Vendedor</option>
            <option value="vendedor" {{ old('role') == 'vendedor' ? 'selected' : '' }}>perito</option>
            <option value="vendedor" {{ old('role') == 'vendedor' ? 'selected' : '' }}>administrador</option>
        </select><br><br>

        <button type="submit">Registrar</button>
        <a href="{{ url('/') }}">Inicio</a>
        </div>
        </div>
    </form>
</body>
</html>
<style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0 auto;
            padding: 20px;
            color: #333;
        }
        .container-from{
            flex-direction:center;
            padding: 20px;
            border-radius:20px
        }
        .container-text{
           flex-direction:center;
            padding :5px 20px;
            margin:10px;
        }
        a{
            background-color: #007bff;
            border-radius:5px;
            text-decoration:none;
            display:inline-block;
            color:white;
            padding:10px 26px;
            font-size: 18px;
            margin-top:8px;
        }
        a:hover{
            cursor:pointer;
            background-color:#0d3e72ff;
        }

        .container {
            margin-top:60px;
            max-width: 800px;
            background: white;
            padding: 30px;
            border-radius: 10px;
            border: 1px solid black;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1, h2 {
            color: #0459b5ff; /* Azul corporativo */
            text-align: center;
        }

        form {
            display: flex;
            flex-direction: column;
        }
        label {
            margin-top: 10px;
            font-weight: bold;
            color: #000000ff;
            font-size:20px
        }
        input, textarea, select {
            padding: 12px;
            margin-top: 5px;
            border:none;
            border-bottom: 1px solid #1a1919ff;
            border-radius: 20px;
            font-size: 16px;
            width: 100%;
            box-sizing: border-box;
            background-color: transparent;
        }
        input:focus, textarea:focus, select:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 5px rgba(0,123,255,0.3);
        }
        button {
            background-color: #007bff;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 5px;
            margin-top: 20px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: background-color 0.3s;
            display: flex;
        }
        button:hover { background-color: #0d3e72ff;
        }
        .nav-links {
            text-align: center;
            margin-bottom: 30px;
        }
        .nav-links a {
            display: inline-block;
            margin: 10px;
            padding: 10px 20px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        .nav-links a:hover {
            background: #0056b3;
        }
        .success {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            border: 1px solid #f5c6cb;
        }
        .errores ul {
            margin: 0;
            padding-left: 20px;
        }
        .errores li {
            margin-bottom: 5px;
        }    @media (max-width: 600px) 
        {
            .container {
                padding: 20px;
                margin: 10px;
            }
            .nav-links a {
                display: block;
                margin: 5px 0;
            }
        }
    </style>