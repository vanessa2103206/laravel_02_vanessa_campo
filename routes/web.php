<?php

use Illuminate\Support\Facades\Route;

// 1. ARRAY DI DATI (Gli articoli del Blog richiesti dalla traccia)
$articoli = [
    1 => [
        'titolo' => 'Il mio viaggio a Parigi',
        'descrizione' => 'Scopri la magia della Torre Eiffel e dei bistrot francesi.',
        'testo' => 'Parigi è una città meravigliosa. In questo articolo vi racconterò i tre giorni passati a spasso per Montmartre, la visita al Museo del Louvre e le passeggiate lungo la Senna al tramonto...'
    ],
    2 => [
        'titolo' => 'Una settimana a Tokyo',
        'descrizione' => 'Tra la tecnologia del futuro e i templi antichi.',
        'testo' => 'Tokyo unisce il futuro alle tradizioni più antiche. Ho esplorato i quartieri di Shibuya e Akihabara, ma ho anche trovato pace nei giardini del tempio Meiji...'
    ],
    3 => [
        'titolo' => 'Weekend low cost a Roma',
        'descrizione' => 'La città eterna vista con gli occhi di un viaggiatore.',
        'testo' => 'Roma è un vero museo a cielo aperto. Dal Colosseo alla Fontana di Trevi, ogni angolo trasuda storia. Ecco i miei consigli per visitarla a piedi spendendo pochissimo...'
    ]
];

// 2. VISTA HOMEPAGE (Passa l'array di articoli alla pagina)
Route::get('/', function () use ($articoli) {
    return view('homepage', ['elencoArticoli' => $articoli]);
})->name('homepage');

// 3. VISTA CHI SIAMO
Route::get('/chi-siamo', function () {
    return view('chi-siamo');
})->name('chi-siamo');

// 4. VISTA SERVIZI
Route::get('/servizi', function () {
    return view('servizi');
})->name('servizi');

// 5. VISTA DI DETTAGLIO PARAMETRICA (Usa {id} come richiesto dal professore)
Route::get('/articolo/{id}', function ($id) use ($articoli) {
    if (!array_key_exists($id, $articoli)) {
        abort(404);
    }
    $singoloArticolo = $articoli[$id];
    return view('dettaglio', ['articolo' => $singoloArticolo]);
})->name('articolo.dettaglio');
