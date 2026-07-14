<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\main\HomeController;
use App\Http\Controllers\main\AboutController;
use App\Http\Controllers\main\ContactController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\MenuController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'about'])->name('about');
Route::get('/menu', [MenuController::class, 'menu'])->name('menu');
Route::get('/services', [HomeController::class, 'services'])->name('services');
Route::get('/contact', [ContactController::class, 'contact'])->name('contact');
// Route::get('/contact_form', function () {
//     return view('contact_form');
// });

Route::post('/send', [MailController::class, 'sendContactMail'])
    ->name('send.contact_mail');