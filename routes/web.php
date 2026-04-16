<?php

use App\Models\Book;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

//mengambil data lewat route langsung
Route::get('/user', function () {
    $users = User::all();//ambil data user melalui model 
    return view('users.index', compact('users'));
});

Route::get('/book', function () {
    $books = Book::with('bookshelf')->get();//ambil data user melalui model 
    return view('books.index', compact('books'));
});



// Route::get('/test', function () {
//     return 'Biji Pecah';
// })->name('testing');

// Route::get('/try', function () {
//     return 'Oshuu';
// });

// Route::redirect('/try', '/test' );

// // Route::view('/mhs','mahasiswa');   

// Route::get('/mhs/{name?}', function ($name = 'OwO') {
//     return view('mahasiswa', ['name' => $name]);
// });

// Route::get('/info', [MahasiswaController::class, 'tampilData'] );

