<?php

namespace eventosys\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Carbon\Carbon;
use eventosys\Cargos;
use eventosys\Empleados;

class CargosController extends Controller
{  
    public function index()
	{
		$cargos=Cargos::all();
		//dd($empleados);
		return view('empresas.cargos.index',["cargos"=>$cargos]);

	}
    public function create()
	{
		return view('empresas.cargos.create');

	}
    public function edit($id)
	{
		$cargo=Cargos::find($id);
			return view('empresas.cargos.edit')
			->with('cargo',$cargo);
	}
    public function store(request $request)
	{
        $this->validate($request,[
            'nombre' => 'required', 
            'salario' => 'required'
        ]);
		$emp= new Cargos;
		$emp->nombre = $request->nombre;
		$emp->salario = $request->salario;
		$emp->save();
        return Redirect::to('cargos');
	}
    public function update(request $request)
	{
    $emp=Cargos::find($request->id);
    $emp->nombre=$request->get('nombre');
    $emp->salario=$request->get('salario');
    $emp->update();
    return Redirect::to('cargos');
    }
	public function verempleados($id)
	{
		$empleados=Empleados::join('cargos', 'cargos.idcargo','=','empleados.idcargo')
		->select('empleados.*','cargos.nombre as cargo','cargos.salario')
		->where('cargos.idcargo','=',$id)
		->get();
		return view('empresas.cargos.listaempleados',["empleados"=>$empleados]);

	}
}
