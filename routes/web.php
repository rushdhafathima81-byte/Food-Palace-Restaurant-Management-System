<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\main\HomeController;
use App\Http\Controllers\main\AboutController;
use App\Http\Controllers\main\ContactController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\main\MenuController;

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;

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

//login
Route::get('/login', [AuthController::class, 'login'])->name('login');

//register
Route::get('/register', [AuthController::class, 'register'])->name('register');


Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotForm'])
    ->name('password.request');

Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])
    ->name('password.email');


Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])
    ->name('password.reset');

Route::post('/reset-password', [ResetPasswordController::class, 'resetPassword'])
    ->name('password.update');

//Mail
Route::post('/send', [MailController::class, 'sendContactMail'])
    ->name('send.contact_mail');