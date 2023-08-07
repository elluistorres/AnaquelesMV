<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/prueba', 'HomeController@pruebaf')->name('prueba1');

Route::get('/home', 'HomeController@DatosHome')->name('home');

Route::get('/test-connection', 'TestController@testConnection');

Route::get('/cotizacion', 'TestController@mostrarCotizacion');
