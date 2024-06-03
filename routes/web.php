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
Route::get('/', 'mapacontroller@mapa')->name('index');
Route::get('/cotizacion/{anaquel}', 'TestController@mostrarCotizacion')->name('data');
Route::get('/masvendido/{LOCALIZ}', 'mapacontroller@masven')->name('masvendido');
Route::get('/acabados', 'mapacontroller@acabados')->name('acabados');
Route::get('/menosvendido/{LOCALIZ}', 'mapacontroller@menos')->name('menosvendido');
Route::get('/totalvendido/{LOCALIZ}', 'mapacontroller@total')->name('totalvendido');
Route::get('/generapdf', 'TestController@pdf');
Route::get('/excel8020', 'Exportcontroller@genexcel');
Route::get('/excel', 'Exportcontroller@exportar')->name('Excel');
Route::get('cotiexcel/{LOCALIZ}','Exportcontroller@exportarcotizacion')->name('cotiexcel');
Route::get('/topmasvendidogen/{periodo}', 'Exportcontroller@masvengen15')->name('masgeneral');
Route::get('/topmas6m/{periodo}', 'Exportcontroller@masven6m')->name('topmas6m');
Route::get('/topmas1a/{periodo}', 'Exportcontroller@masven1a')->name('topmas1a');
Route::get('/topmas3m/{periodo}', 'Exportcontroller@masven3m')->name('topmas3m');










