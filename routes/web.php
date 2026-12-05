<?php
Route::get('/', function () {
   return view('auth/login');
});
Route::get('/home', 'HomeController@index')->name('home');
Route::get('newparticipante', 'HomeController@addparticipante')->name('newparticipante');
Route::post('saveparticipante', 'HomeController@store')->name('saveparticipante');
Route::post('validaparticipante', 'HomeController@validar')->name('validaparticipante');
Route::get('comprobante/{id}', 'HomeController@ficha')->name('comprobante');
//Auth::routes();
Route::auth();


//evebtos 
Route::get('eventos', 'EventosController@index')->name('eventos');
Route::get('eventos/create', 'EventosController@create')->name('eventos/create');
Route::post('guardarevento', 'EventosController@store')->name('guardarevento');
Route::get('editevento/{id}', 'EventosController@edit')->name('editevento');
Route::post('actualizaevento', 'EventosController@update')->name('actualizaevento');
//participantes
Route::get('participantes', 'ParticipantesController@index')->name('participantes');
Route::get('participante/create', 'ParticipantesController@create')->name('participante/create');
Route::post('guardarparticipante', 'ParticipantesController@store')->name('guardarparticipante');
Route::get('editarparticipante/{id}', 'ParticipantesController@edit')->name('editarparticipante');
Route::post('actualizaparticipante', 'ParticipantesController@update')->name('actualizaparticipante');

//empleados
Route::get('empleados', 'EmpleadosController@index')->name('empleados');
Route::get('empleado/create', 'EmpleadosController@create')->name('empleado/create');
Route::post('guardarempleado', 'EmpleadosController@store')->name('guardarempleado');
Route::get('editarempleado/{id}', 'EmpleadosController@edit')->name('editarempleado');
Route::get('fichaempleado/{id}', 'EmpleadosController@ficha')->name('fichaempleado');
Route::post('actualizaempleado', 'EmpleadosController@update')->name('actualizaempleado');
Route::post('validaempleado', 'EmpleadosController@validar')->name('validaempleado');
//liquidacion
Route::get('liquidacion', 'LiquidacionController@index')->name('liquidacion');
Route::get('liquidacion/create', 'LiquidacionController@create')->name('liquidacion/create');
Route::post('validaliquidacion', 'LiquidacionController@consultar')->name('validaliquidacion');
Route::post('guardarliquidacion', 'LiquidacionController@store')->name('guardarliquidacion');
Route::get('fichaliquidacion/{id}', 'LiquidacionController@ficha')->name('fichaliquidacion');

//empresas
Route::get('empresas', 'EmpresasController@index')->name('empresas');
Route::get('empresa/create', 'EmpresasController@create')->name('empresa/create');
Route::post('guardarempresa', 'EmpresasController@store')->name('guardarempresa');
Route::get('editarempresa/{id}', 'EmpresasController@edit')->name('editarempresa');
Route::post('actualizaempresa', 'EmpresasController@update')->name('actualizaempresa');
//asignaciones
Route::get('asignaciones', 'AsignacionesController@index')->name('asignaciones');
Route::get('asignacion/create', 'AsignacionesController@create')->name('asignacion/create');
Route::post('guardarasignacion', 'AsignacionesController@store')->name('guardarasignacion');
Route::get('editarasignacion/{id}', 'AsignacionesController@edit')->name('editarasignacion');
Route::post('actualizaasignacion', 'AsignacionesController@update')->name('actualizaasignacion');
//cargos
Route::get('cargos', 'CargosController@index')->name('cargos');
Route::get('cargos/create', 'CargosController@create')->name('cargos/create');
Route::post('guardarcargo', 'CargosController@store')->name('guardarcargo');
Route::get('editarcargo/{id}', 'CargosController@edit')->name('editarcargo');
Route::get('verempleadoscargo/{id}', 'CargosController@verempleados')->name('verempleadoscargo');
Route::post('actualizacargo', 'CargosController@update')->name('actualizacargo');
//deducciones
Route::get('deducciones', 'DeduccionesController@index')->name('deducciones');
Route::get('deduccion/create', 'DeduccionesController@create')->name('deduccion/create');
Route::post('guardardeduccion', 'DeduccionesController@store')->name('guardardeduccion');
Route::get('editardeduccion/{id}', 'DeduccionesController@edit')->name('editardeduccion');
Route::post('actualizadeduccion', 'DeduccionesController@update')->name('actualizadeduccion');
//prestamos
Route::post('guardarprestamo', 'PrestamosController@store')->name('guardarprestamo');
Route::get('reporteprestamo', 'PrestamosController@prestamo')->name('reporteprestamo');

//nomina
Route::get('nomina', 'NominaController@index')->name('nomina');
Route::get('crearnomina', 'NominaController@create')->name('crearnomina');
Route::post('guardarnomina', 'NominaController@store')->name('guardarnomina');
Route::get('planilla', 'NominaController@cargarplanilla')->name('planilla');
Route::get('planillabs', 'NominaController@cargarplanillabs')->name('planillabs');
Route::post('guardaregistro', 'NominaController@almacenaregistro')->name('guardaregistro');
Route::post('guardaregistronomina', 'NominaController@registronomina')->name('guardaregistronomina'); 
Route::post('anularnomina', 'NominaController@anularnomina')->name('anularnomina'); 

//planilla
Route::get('planillanomina', 'PlanillaController@index')->name('planillanomina');
Route::get('verplanilla', 'PlanillaController@verplanilla')->name('verplanilla');
Route::post('eliminarregistro', 'PlanillaController@destroy')->name('eliminarregistro');
Route::get('recibo', 'PlanillaController@recibo')->name('recibo');


Auth::routes();
//cosecha
Route::get('depositoempresa', 'DepositoController@index')->name('depositoempresa');
Route::post('guardagestion', 'DepositoController@store')->name('guardagestion');
Route::post('guardasalida', 'DepositoController@salida')->name('guardasalida');
Route::post('guardasociedad', 'DepositoController@guardar')->name('guardasociedad');
Route::get('verinforme/{id}', 'DepositoController@verinforme')->name('verinforme');
Route::get('depositodistribucion', 'DepositoController@distribucion')->name('depositodistribucion');
//reportes
Route::get('reportenomina', 'ReportesController@index')->name('reportenomina');
Route::get('reportempleado', 'ReportesController@listaempleado')->name('reportempleado');
Route::get('reportparticipantes', 'ReportesController@listaparticipantes')->name('reportparticipantes');
Route::get('reportedeposito', 'ReportesController@reportedeposito')->name('reportedeposito');
Route::get('reportevento', 'ReportesController@reportevento')->name('reportevento');
//Route::get('reporteprestamo', 'ReportesController@prestamo')->name('reporteprestamo');

