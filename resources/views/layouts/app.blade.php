<!DOCTYPE html>
<html>
<head>
    <title>Data Sparepart Motor</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

    <div class="container">

        <a class="navbar-brand" href="/">
            Data Sparepart
        </a>

        <div>

            <a href="{{ route('categories.index') }}"
               class="btn btn-outline-light">

                Categories

            </a>

            <a href="{{ route('products.index') }}"
               class="btn btn-outline-warning">

                Products

            </a>

        </div>

    </div>

</nav>

<div class="container mt-4">

    @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

    @endif

    @yield('content')

</div>

</body>

</html>