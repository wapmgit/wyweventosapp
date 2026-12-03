<?php

namespace eventosys\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Carbon\Carbon;
use eventosys\Asignaciones;

class AsignacionesController extends Controller
{
    public function index()
	{
		$asignaciones=Asignaciones::all();
		return view('asignaciones.asignaciones.index',["asignaciones"=>$asignaciones]);

	}  
    public function create()
	{
		return view('asignaciones.asignaciones.create');

	}
        public function edit($id)
	{
		$asignacion=Asignaciones::find($id);
			return view('asignaciones.asignaciones.edit')
			->with('asignacion',$asignacion);
	}
    public function store(request $request)
	{
        $this->validate($request,[
            'nombre' => 'required', 
            'salario' => 'required'
        ]);
		$emp= new Asignaciones;
		$emp->nombre = $request->nombre;
		$emp->nombrecorto = $request->ncorto;
		$emp->monto = $request->salario;
		$emp->save();
        return Redirect::to('asignaciones');
	}
    public function update(request $request)
	{
    $emp=Asignaciones::find($request->id);
    $emp->nombre=$request->get('nombre');
	$emp->nombrecorto=$request->get('ncorto');
    $emp->monto=$request->get('salario');
    $emp->update();
    return Redirect::to('asignaciones');
    }
}
