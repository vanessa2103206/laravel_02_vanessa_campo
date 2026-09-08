<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Dettaglio Articolo</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="p-5 bg-white shadow rounded">
            <h1>{{ $articolo['titolo'] }}</h1>
            <hr>
            <p class="fs-5 mt-4 text-secondary" style="line-height: 1.8;">
                {{ $articolo['testo'] }}
            </p>
            <a href="{{ route('homepage') }}" class="btn btn-secondary mt-4">Torna alla Home</a>
        </div>
    </div>

</body>
</html>
