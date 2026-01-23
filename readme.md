
## Resumen Ejecutivo

Anaqueles MV es una aplicación web desarrollada para optimizar la exhibición de productos en ferreterías mediante análisis de ventas, clasificación Pareto 80/20 y visualización interactiva de anaqueles.  

El sistema permite identificar productos de alta y baja rotación, apoyar decisiones de surtido para nuevas sucursales y mejorar la experiencia de compra a través de mapas SVG interactivos y reportes automatizados.

Descripción
Anaqueles MV combina programación web y análisis de marketing para identificar los anaqueles con mejores y menores ventas, aplicar Pareto 80/20 y reorganizar productos de forma estratégica. Mejora la experiencia de compra, prioriza productos para nuevas sucursales y optimiza inventario detectando alta y baja rotación.

## Problema que resuelve

En ferreterías con alta rotación de inventario, la mala distribución de productos en anaqueles provoca:
- Baja visibilidad de productos clave
- Sobrestock de artículos de baja rotación
- Decisiones poco informadas para nuevas sucursales

Anaqueles MV aborda este problema aplicando análisis Pareto 80/20 y visualización interactiva para priorizar productos estratégicos.

Arquitectura
Patrón MVC (Laravel 5.4.36).
Backend: PHP 5.6.31, Laravel.
Frontend: Blade + Bootstrap.
BD: SQL Server.
Análisis: Algoritmo Pareto 80/20.
Reportes: Exportación a Excel/PDF.
Tecnologías
Laravel Framework 5.4.36
PHP 5.6.31 (CLI)
Composer 2.2.21
Bootstrap (frontend)
SQL Server
npm (compilación de assets)
Requisitos previos
PHP >= 5.6.31 (respetar la versión)
Composer
SQL Server
Servidor web (Apache de XAMPP v3.2.1 para pruebas) o IIS con módulo FastCGI, dll de la versión de PHP y documentos predeterminados configurados
npm / Node para compilar assets
Instalación
Clonar el repositorio.
composer install
Copiar .env.example a .env.
Configurar credenciales de base de datos en .env.
(Opcional) Migraciones: php artisan migrate si aplican.
Dependencias frontend: npm install.
Compilar assets: npm run dev.
Levantar servidor local: php artisan serve.
Configuración de entorno (.env)
Variables clave:

APP_URL=http://127.0.0.1:8000
DB_CONNECTION=sqlsrv
DB_DATABASE=TU_BASE
DB_USERNAME=TU_USUARIO
DB_PASSWORD=TU_PASSWORD
(Todas las demás variables pueden heredarse de .env.example).

Rutas principales (web.php)
Auth::routes(); // Autenticación Laravel
Route::get('/', 'mapacontroller@mapa')->name('index'); // Vista principal con mapa y dashboard
Route::get('/cotizacion/{anaquel}', 'TestController@mostrarCotizacion')->name('data'); // Detalle/modal de un anaquel
Route::get('/masvendido/{LOCALIZ}', 'mapacontroller@masven')->name('masvendido'); // Top más vendido por anaquel
Route::get('/acabados', 'mapacontroller@acabados')->name('acabados'); // Vista de departamento Acabados
Route::get('/menosvendido/{LOCALIZ}', 'mapacontroller@menos')->name('menosvendido'); // Menos vendido por anaquel
Route::get('/totalvendido/{LOCALIZ}', 'mapacontroller@total')->name('totalvendido'); // Total vendido por anaquel
Route::get('/generapdf', 'TestController@pdf'); // Genera PDF de cotización/reporte
Route::get('/excel8020', 'Exportcontroller@genexcel'); // Exporta análisis 80/20 a Excel
Route::get('/excel', 'Exportcontroller@exportar')->name('Excel'); // Exporta reporte general a Excel
Route::get('cotiexcel/{LOCALIZ}','Exportcontroller@exportarcotizacion')->name('cotiexcel'); // Exporta cotización a Excel
Route::get('/topmasvendidogen/{periodo}', 'Exportcontroller@masvengen15')->name('masgeneral'); // Top ventas general por periodo
Route::get('/topmas6m/{periodo}', 'Exportcontroller@masven6m')->name('topmas6m'); // Top ventas 6 meses
Route::get('/topmas1a/{periodo}', 'Exportcontroller@masven1a')->name('topmas1a'); // Top ventas 1 año
Route::get('/topmas3m/{periodo}', 'Exportcontroller@masven3m')->name('topmas3m'); // Top ventas 3 meses
Modelos (carpeta app/)
anaq_topmodel.php: consultas de tops de productos más vendidos en distintos periodos.
anaqueles8020Model.php: cálculos Pareto 80/20, ranking de productos y soporte para reportes genexcel/exportar.
anaquelesmodel.php: importa formas SVG de las casillas para renderizar dinámicamente el mapa de anaqueles.
Controladores (carpeta app/Controllers/)
mapacontroller.php
mapa(): muestra el mapa principal con anaqueles y métricas.
masven($LOCALIZ): retorna top de ventas para el anaquel.
menos($LOCALIZ): retorna productos con menor rotación.
total($LOCALIZ): totales de venta por anaquel.
acabados(): vista específica del departamento Acabados.
TestController.php
mostrarCotizacion($anaquel): carga datos del anaquel en el modal de cotización.
pdf(): genera PDF de cotización/reporte.
Exportcontroller.php
genexcel(): exporta análisis Pareto 80/20 a Excel.
exportar(): exporta reporte general a Excel.
exportarcotizacion($LOCALIZ): exporta cotización a Excel.
masvengen15($periodo): top ventas general por periodo.
masven6m($periodo): top ventas últimos 6 meses.
masven1a($periodo): top ventas último año.
masven3m($periodo): top ventas últimos 3 meses.
Vistas clave
inicio.blade.php: página principal; menú de más vendidos, acceso a tops por periodo, mapa SVG interactivo de anaqueles y de Acabados.
cotizacion.blade.php: modal/detalle del anaquel seleccionado; muestra información y opciones adicionales.
(Otras vistas siguen la convención de rutas anteriores; cada ruta apunta a su Blade correspondiente).
Flujo de mapas y modal
El mapa SVG se renderiza dinámicamente con datos de anaquelesmodel.php.
En Acabados, el polígono con data-ajax-url="{{ route('data', ['anaquel' => $anaquel->anaquel]) }}" abre el modal (cotizacion.blade.php) y carga datos vía AJAX.
En el modal, el menú <ul id="dropdown-menu" class="dropdown-menu"> se rellena dinámicamente según el anaquel seleccionado.
El bloque:
@if(!empty($fecha_actualizacion))
    <p class="actualizacion">Última actualización: {{ $fecha_actualizacion }}</p>
@endif
muestra la fecha de última actualización de datos para dar contexto al usuario.
Uso
Levantar el servidor: php artisan serve.
Acceder: http://127.0.0.1:8000.
Navegar desde el menú “Más vendidos” hacia los distintos tops (3m/6m/1a/general) y reportes Excel/PDF.
Seleccionar anaqueles en el mapa para abrir el modal de detalle/cotización.
Reportes y exportaciones
Pareto 80/20: GET /excel8020.
Reporte general: GET /excel.
Cotización específica: GET /cotiexcel/{LOCALIZ}.
PDF de cotización: GET /generapdf.
Despliegue
Apache (XAMPP 3.2.1): habilitar mod_rewrite, document root apuntando a public/, asegurar PHP 5.6.31.
IIS: instalar FastCGI, registrar la dll de PHP 5.6.31, configurar documentos predeterminados y ruta public/ como raíz.
Licencia
Propiedad intelectual MV S.A. de C.V.

Autor
DEV. Luis Alberto Torres Sánchez

