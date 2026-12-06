<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/profile', function () {
    $userName = '太郎';
    $isAdmin = true;
    $skills = ['PHP', 'HTML', 'CSS', 'JavaScript'];

    return view('profile', [
        'name' => $userName,
        'is_admin' => $isAdmin,
        'skills' => $skills,
    ]);
})->name('profile');

Route::get('/posts', [PostController::class, 'index'])
->name('posts.index');