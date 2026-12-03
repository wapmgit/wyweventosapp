<?php

namespace eventosys\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Carbon\Carbon;
use eventosys\Participantes;

class ParticipantesController extends Controller
{
	public function __construct()
    {
     $this->middleware('auth');
    }
        public function index()
	{
		$data=Participantes::all();
		return view('participantes.participante.index',["data"=>$data]);

	}
	public function create()
	{
		return view('participantes.participante.create');

	}
	public function store(request $request)
	{
		$mytime=Carbon::now('America/Caracas');
        $this->validate($request,[
            'nombres' => 'required', 
            'cedula' => 'required'
        ]);
		$emp= new Participantes;
		$emp->nombres = $request->nombres;
		$emp->cedula = $request->cedula;
		$emp->telefono = $request->telefono;
		$emp->direccion = $request->direccion;
		$emp->idestado = 0;
		$emp->idmunicipio = 0;
		$emp->idparroquia = 0;
		$emp->sexo = $request->sexo;
		$emp->f_nacimiento = $request->fecha_nacimiento;
		$emp->save();

	    return Redirect::to('participantes');
	}
	public function edit($id)
	{
		$data=Participantes::find($id);
			return view('participantes.participante.edit')
			->with('data',$data);
	}

	public function update(request $request)
	{
    $emp=Participantes::find($request->id);
    $emp->nombres=$request->get('nombres');
    $emp->cedula=$request->get('cedula');
    $emp->telefono=$request->get('telefono');
    $emp->direccion=$request->get('direccion');
    $emp->sexo=$request->get('sexo');
    $emp->f_nacimiento=$request->get('fecha_nacimiento');
    $emp->update();
    return Redirect::to('participantes');
    }}
