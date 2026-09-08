<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Homepage - Blog Viaggi</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('homepage') }}">Zaino in Spalla</a>
            <div>
                <a class="text-white me-3 text-decoration-none" href="{{ route('chi-siamo') }}">Chi Siamo</a>
                <a class="text-white text-decoration-none" href="{{ route('servizi') }}">Servizi</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <h1 class="mb-4">Il mio Blog di Viaggi</h1>
        
        <div class="row">
            @foreach($elencoArticoli as $id => $articolo)
                <div class="col-md-4 mb-3">
                    <div class="card h-100 shadow-sm p-3">
                        <h3>{{ $articolo['titolo'] }}</h3>
                        <p class="text-muted">{{ $articolo['descrizione'] }}</p>
                        <a href="{{ route('articolo.dettaglio', ['id' => $id]) }}" class="btn btn-primary btn-sm mt-auto">Leggi l'articolo</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</body>
</html>
