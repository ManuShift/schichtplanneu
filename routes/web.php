<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\VeranstaltungController;

Route::get('/', function () {
    return view('startseite');
});

Route::get('/infos', function () {
    return view('infosueberdenverein');
});

Route::get('/mitmachen', function () {
    return view('mitmachen');
});

Route::get('/startseite', function () {
    return view('startseite');
});

Route::get('/veranstaltungen', [VeranstaltungController::class, 'index']);

// Nur der Name der Methode als String, ohne Klammern oder Variablen
Route::get('/{eventName}', [VeranstaltungController::class, 'showShifts'])->name('event.show');

/*Route::get('/veranstaltungen', function () {
    return view('veranstaltungen');
});*/
