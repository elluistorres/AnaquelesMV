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
/*Route::get('/cotizacion', 'TestController@mostrarCotizacion');*/
Route::get('/cd', 'mapacontroller@mapa')->name('cd');
/*Route::get('/id/{anaquel}', 'mapacontroller@mostrarDato')->name('data');*/
/*Route::get('/id/{anaquel}', 'TestController@mostrarCotizacion')->name('data');
Route::get('/prueba', 'TestController@abrirModal')->name('prueba');
/*Route::get('/masvendido/{$LOCALIZ}', 'mapacontroller@index')->name('masvendido');*/
/*Route::get('/id/{anaquel}', 'mapacontroller@index')->name('masvendido');*/
Route::get('/cotizacion/{anaquel}', 'TestController@mostrarCotizacion')->name('data');
Route::get('/masvendido/{LOCALIZ}', 'mapacontroller@index')->name('masvendido');
Route::get('/acabados', 'mapacontroller@acabados')->name('acabados');
Route::get('/menosvendido/{LOCALIZ}', 'mapacontroller@menos')->name('menosvendido');
Route::get('/totalvendido/{LOCALIZ}', 'mapacontroller@total')->name('totalvendido');
Route::get('/mostrar', 'mapacontroller@mostrar8020');






