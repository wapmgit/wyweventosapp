<?php

namespace eventosys\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Carbon\Carbon;
use eventosys\Deducciones;
use DB;

class DeduccionesController extends Controller
{
    public function index()
	{
		$deducciones=Deducciones::all();
		return view('deducciones.deducciones.index',["deducciones"=>$deducciones]);

	}  
    public function create()
	{
		return view('deducciones.deducciones.create');

	}
        public function edit($id)
	{
		$deduccion=Deducciones::find($id);
			return view('deducciones.deducciones.edit')
			->with('deduccion',$deduccion);
	}
    public function store(request $request)
	{
        $this->validate($request,[
            'nombre' => 'required', 
            'salario' => 'required'
        ]);
		$emp= new Deducciones;
		$emp->nombre = $request->nombre;
		$emp->nombrecorto = $request->ncorto;
		$emp->monto = $request->salario;
		$emp->save();
        return Redirect::to('deducciones');
	}
    public function update(request $request)
	{
    $emp=Deducciones::find($request->id);
    $emp->nombre=$request->get('nombre');
	$emp->nombrecorto=$request->get('ncorto');
    $emp->monto=$request->get('salario');
    $emp->update();
    return Redirect::to('deducciones');
    }
}
