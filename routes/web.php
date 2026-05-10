<?php

use Illuminate\Support\Facades\Route;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/veraa', function () {

    $daftarTugas = Tugas::all();

    return view('daftar-tugas', compact('daftarTugas'));
});

Route::post('/veraa', function (Request $request) {
Tugas::create(['deskripsi' => $request->deskripsi]);

return Redirect('/veraa');
});