<!--routes/web.php-->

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
// Home muestra el mapa principal de anaqueles en inicio.blade.php
Route::get('/', 'mapacontroller@mapa')->name('index');
// Devuelve el detalle de cotizacion de un anaquel puntual en un modal
Route::get('/cotizacion/{anaquel}', 'TestController@mostrarCotizacion')->name('data');
// Lista el top 5 de productos mas vendidos para un anaquel
Route::get('/masvendido/{LOCALIZ}', 'mapacontroller@masven')->name('masvendido');
// Muestra el mapa dedicado al departamento de acabados
Route::get('/acabados', 'mapacontroller@acabados')->name('acabados');
// Lista el top 5 de productos menos vendidos para un anaquel
Route::get('/menosvendido/{LOCALIZ}', 'mapacontroller@menos')->name('menosvendido');
// Resume el total vendido por uno o varios anaqueles
Route::get('/totalvendido/{LOCALIZ}', 'mapacontroller@total')->name('totalvendido');
// Genera el PDF con informacion 80/20
Route::get('/generapdf', 'TestController@pdf');
// Despliega la vista con resultados 80/20 y totales
Route::get('/excel8020', 'Exportcontroller@genexcel');
// Exporta la tabla 80/20 a Excel
Route::get('/excel', 'Exportcontroller@exportar')->name('Excel');
// Exporta la cotizacion completa de un anaquel
Route::get('cotiexcel/{LOCALIZ}','Exportcontroller@exportarcotizacion')->name('cotiexcel');
// Top de mas vendidos en general por periodo (15 dias)
Route::get('/topmasvendidogen/{periodo}', 'Exportcontroller@masvengen15')->name('masgeneral');
// Top de mas vendidos en los ultimos 6 meses
Route::get('/topmas6m/{periodo}', 'Exportcontroller@masven6m')->name('topmas6m');
// Top de mas vendidos en el ultimo ano
Route::get('/topmas1a/{periodo}', 'Exportcontroller@masven1a')->name('topmas1a');
// Top de mas vendidos en los ultimos 3 meses
Route::get('/topmas3m/{periodo}', 'Exportcontroller@masven3m')->name('topmas3m');







