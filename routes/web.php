<?php

use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


// Imagine Laravel is a receptionist at an office.
//  When someone (browser) walks in and asks for something (a URL), 
// Laravel checks the routes and says, ‘Let me connect you 
// to the right department (controller/view).'

Route::get('/', function () {
    return view('welcome');
});


Route::get('/greet', function () {
    return view('greet');
});

Route::get('/contact', [ContactController::class, 'index']);