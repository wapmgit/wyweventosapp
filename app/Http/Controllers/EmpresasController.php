<?php

namespace eventosys\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Carbon\Carbon;
use eventosys\Empresas;

class EmpresasController extends Controller
{
	public function __construct()
    {
     $this->middleware('auth');
    }
    
    public function index()
	{
		$empresas=Empresas::all();
		//dd($empleados);
		return view('empresas.empresas.index',["empresa"=>$empresas]);

	}
        public function create()
	{
		return view('empresas.empresas.create');

	}
    public function store(request $request)
	{
		$mytime=Carbon::now('America/Caracas');
        $this->validate($request,[
            'nombre' => 'required', 
            'rif' => 'required'
        ]);
		$img="sinfoto.jpg";
		$emp= new Empresas;
		$emp->nombre = $request->nombre;
		$emp->rif = $request->rif;
        $emp->email = $request->email;
		$emp->telefono = $request->telefono;
		$emp->representante = $request->representante;
		$emp->direccion = $request->direccion;
			if(!empty($request->file('foto'))){
			$file = $request->file('foto');
			$img = $file->getClientOriginalName();		
        	\Storage::disk('local')->put($img, \File::get($file));
			}
		$emp->logo=$img;
		$emp->save();
        $empresas=Empresas::all();
		return view('empresas.empresas.index',["empresa"=>$empresas]);
	}
    public function edit($id)
	{
		$empresa=Empresas::find($id);
			return view('empresas.empresas.edit')
			->with('empresa',$empresa);
	}
    public function update(request $request)
	{
    $emp=Empresas::find($request->id);
    $emp->nombre=$request->get('nombre');
    $emp->rif=$request->get('rif');
    $emp->email=$request->get('email');
    $emp->telefono=$request->get('telefono');
    $emp->representante=$request->get('representante');
    $emp->direccion=$request->get('direccion');
    if(!empty($request->file('foto'))){
        $file = $request->file('foto');
        $img = $file->getClientOriginalName();		
        \Storage::disk('local')->put($img, \File::get($file));
        $emp->logo=$img;
        }
    $emp->update();
    return Redirect::to('empresas');
    }
}
