<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Biblioteca')</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
    <style>
    .pagination svg {
        width: 16px !important;
        height: 16px !important;
    }

    .pagination {
        justify-content: center;
        margin-bottom: 0;
    }

    .pagination .page-link {
        padding: 6px 12px;
        font-size: 14px;
    }
</style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container-fluid px-5">
        <a class="navbar-brand" href="{{ route('libros.index') }}">
            Biblioteca
        </a>

        <div class="navbar-nav">
            <a class="nav-link" href="{{ route('libros.index') }}">Libros</a>
            <a class="nav-link" href="{{ route('prestamos.index') }}">Préstamos</a>
        </div>
    </div>
</nav>

<main class="container-fluid px-5">
    @yield('content')
</main>

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

</body>
</html>