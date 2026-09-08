<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inserisci Film</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 shadow p-4 rounded bg-white">
                <h2 class="mb-4 text-primary text-center">Inserisci il tuo film preferito:</h2>
                
                @if(session('successMessage'))
                    <div class="alert alert-success">
                        {{ session('successMessage') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('movie.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="title" class="form-label">Titolo:</label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="director" class="form-label">Regista:</label>
                        <input type="text" class="form-control" id="director" name="director" required>
                    </div>
                    <div class="mb-3">
                        <label for="year" class="form-label">Anno di uscita:</label>
                        <input type="text" class="form-control" id="year" name="year" required>
                    </div>
                    <div class="mb-3">
                        <label for="plot" class="form-label">Trama:</label>
                        <textarea class="form-control" id="plot" name="plot" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Inserisci il tuo film</button>
                </form>
            </div>
        </div>
    </div>

</body>
</html>
