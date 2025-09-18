<?php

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

Route::get('/', function () {
    return view('clientPanel.home');
})->name('index');

Route::get('/contact', function () {
    return view('clientPanel.contact');
})->name('contact');

Route::get('/about', function () {
    return view('clientPanel.about');
})->name('about');

Route::get('/shop-detail', function () {
    return view('clientPanel.shop-detail');
})->name('shop-detail');

Route::get('/shop-cart', function () {
    return view('clientPanel.shop-cart');
})->name('shop-cart');

Route::get('/shop', function () {
    return view('clientPanel.shop');
})->name('shop');

Route::get('/dashboard ', function () {
    return view(view: 'adminPanel.dashboard');
})->name('dashboard');

Route::get('/login ', function () {
    return view(view: 'auth.signin');
})->name('signin');

/* Books */
Route::get('/books', function () {
    return view('adminPanel.book');
})->name('books');
Route::delete('/books/{book}', function ($book) {})->name('books.destroy');
Route::post('/books/{book}', function ($book) {})->name('books.update');
Route::post('/books', function ($book) {})->name('books.store');

/* Category */
Route::get('/category', function () {
    return view('adminPanel.category');
})->name('category.index');
Route::post('/category/{category}', function ($category) {})->name('categories.update');
Route::delete('/category/{category}', function ($category) {})->name('categories.destroy');
Route::post('/category', function () {})->name('categories.store');

/* Orders */
Route::get('/order', function () {
    return view('adminPanel.order');
})->name('orders.index');
Route::post('/order/{order}', function ($order) {})->name('orders.update');
Route::delete('/order/{order}', function ($order) {})->name('orders.destroy');
Route::post('/order', function () {})->name('orders.store');
Route::get('/order_treaty', function () {
    return view('adminPanel.orderTreaty');
})->name('ordersTreaty.index');

/* Configurations */
Route::get('/configurations', function () {
    return view('adminPanel.configuration');
})->name('configurations.index');
Route::post('configurations', function ($config) {})->name('configurations.store');
Route::put('configurations/{config}', function ($config) {})->name('configurations.update');
Route::delete('configurations/{config}', function ($config) {})->name('configurations.destroy'); // optionnel

/* Mails */
Route::get('/mail', function () {
    return view('adminPanel.mail');
})->name('mail.index');
Route::post('/mail', function () {})->name('mail.store');
Route::put('/mail/{mail}', function ($mail) {})->name('mail.update');
Route::delete('/mail/{mail}', function ($mail) {})->name('mail.destroy'); // optionnel

/* Profile */
Route::get('/profile', function () {
    return view('adminPanel.profile');
})->name('profile.index');
Route::put('/profile/{profile}', function ($profile) {})->name('profile.update');