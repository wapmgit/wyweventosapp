<?php

namespace eventosys\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Carbon\Carbon;
use eventosys\Eventos;

class EventosController extends Controller
{
    	public function __construct()
    {
     $this->middleware('auth');
    }
        public function index()
	{
		$data=Eventos::all();
		return view('eventos.evento.index',["data"=>$data]);

	}
	        public function create()
	{
		return view('eventos.evento.create');

	}
    public function store(request $request)
	{
		$mytime=Carbon::now('America/Caracas');
        $this->validate($request,[
            'descripcion' => 'required', 
            'inicio' => 'required'
        ]);
		$emp= new Eventos;
		$emp->descripcion = $request->descripcion;
		$emp->inicio = $request->inicio;
		if(!empty($request->file('patro1'))){
			$file = $request->file('patro1');
			$img = $file->getClientOriginalName();		
        	\Storage::disk('local')->put($img, \File::get($file));
			}
		$emp->patro1=$img;
			if(!empty($request->file('patro2'))){
			$file = $request->file('patro2');
			$img = $file->getClientOriginalName();		
        	\Storage::disk('local')->put($img, \File::get($file));
			}
		$emp->patro2=$img;
			if(!empty($request->file('patro3'))){
			$file = $request->file('patro3');
			$img = $file->getClientOriginalName();		
        	\Storage::disk('local')->put($img, \File::get($file));
			}
		$emp->patro3=$img;
			if(!empty($request->file('patro4'))){
			$file = $request->file('patro4');
			$img = $file->getClientOriginalName();		
        	\Storage::disk('local')->put($img, \File::get($file));
			}
		$emp->patro4=$img;
			if(!empty($request->file('patro5'))){
			$file = $request->file('patro5');
			$img = $file->getClientOriginalName();		
        	\Storage::disk('local')->put($img, \File::get($file));
			}
		$emp->patro5=$img;
			if(!empty($request->file('patro6'))){
			$file = $request->file('patro6');
			$img = $file->getClientOriginalName();		
        	\Storage::disk('local')->put($img, \File::get($file));
			}
		$emp->patro6=$img;
		$emp->save();

	    return Redirect::to('eventos');
	}
	    public function edit($id)
	{
		$data=Eventos::find($id);
			return view('eventos.evento.edit')
			->with('data',$data);
	}
	    public function update(request $request)
	{
    $emp=Eventos::find($request->id);
    $emp->descripcion=$request->get('descripcion');
    $emp->inicio=$request->get('inicio');
    $emp->estatus=$request->get('estatus');
	if(!empty($request->file('patro1'))){
			$file = $request->file('patro1');
			$img = $file->getClientOriginalName();		
        	\Storage::disk('local')->put($img, \File::get($file));
			}
		$emp->patro1=$img;
			if(!empty($request->file('patro2'))){
			$file = $request->file('patro2');
			$img = $file->getClientOriginalName();		
        	\Storage::disk('local')->put($img, \File::get($file));
			}
		$emp->patro2=$img;
			if(!empty($request->file('patro3'))){
			$file = $request->file('patro3');
			$img = $file->getClientOriginalName();		
        	\Storage::disk('local')->put($img, \File::get($file));
			}
		$emp->patro3=$img;
			if(!empty($request->file('patro4'))){
			$file = $request->file('patro4');
			$img = $file->getClientOriginalName();		
        	\Storage::disk('local')->put($img, \File::get($file));
			}
		$emp->patro4=$img;
			if(!empty($request->file('patro5'))){
			$file = $request->file('patro5');
			$img = $file->getClientOriginalName();		
        	\Storage::disk('local')->put($img, \File::get($file));
			}
		$emp->patro5=$img;
			if(!empty($request->file('patro6'))){
			$file = $request->file('patro6');
			$img = $file->getClientOriginalName();		
        	\Storage::disk('local')->put($img, \File::get($file));
			}
		$emp->patro6=$img;
    $emp->update();
    return Redirect::to('eventos');
    }
}
