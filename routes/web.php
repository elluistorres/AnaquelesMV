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

Route::get('/test-connection', 'TestController@testConnection');
Route::get('/home', 'HomeController@DatosHome')->name('home');
Route::get('/', 'mapacontroller@mapa')->name('index');
Route::get('/cotizacion/{anaquel}', 'TestController@mostrarCotizacion')->name('data');
Route::get('/masvendido/{LOCALIZ}', 'mapacontroller@index')->name('masvendido');
Route::get('/acabados', 'mapacontroller@acabados')->name('acabados');
Route::get('/menosvendido/{LOCALIZ}', 'mapacontroller@menos')->name('menosvendido');
Route::get('/totalvendido/{LOCALIZ}', 'mapacontroller@total')->name('totalvendido');
Route::get('/mostrar', 'mapacontroller@mostrar8020');
Route::get('/generapdf', 'TestController@pdf');
Route::get('/excel', 'Exportcontroller@exportar')->name('Excel');







