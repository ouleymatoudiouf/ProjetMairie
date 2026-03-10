<!DOCTYPE html>
<html>
<head>
    <title>Gestion Retraite - Mairie</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#">Gestion RH</a>
        <div>
            <a href="{{ route('agents.index') }}" class="btn btn-light btn-sm">Agents</a>
            <a href="{{ route('directions.index') }}" class="btn btn-light btn-sm">Directions</a>
            <a href="{{ route('decisions.index') }}" class="btn btn-light btn-sm">Décisions</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>
