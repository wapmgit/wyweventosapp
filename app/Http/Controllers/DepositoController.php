<?php

namespace eventosys\Http\Controllers;
use eventosys\Deposito;
use eventosys\Movcosecha;
use eventosys\Porcentaje;
use eventosys\Socios;
use Carbon\Carbon;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use DB;

class DepositoController extends Controller
{
    public function index()
	{
		$deposito=Deposito::join('nominas as no','deposito.idnomina','=','no.idnomina')
		->join('empresas as em','em.idempresa','=','deposito.idempresa')
		->leftjoin('porcentaje as por','por.idregistro','=','deposito.idregistro')
		->select('deposito.*','em.nombre','em.rif','no.idnomina','no.desde','no.hasta','por.idp')
		-> where('no.cosecha',1)
		->groupby('deposito.idregistro')
		->get();
		$socios=Socios::all();
		//dd($deposito);
		return view('empresas.deposito.index',["deposito"=>$deposito,"socios"=>$socios]);   
	}
	    public function store(request $request)
	{        
		$emp= new Movcosecha;
		$emp->idregistro = $request->registro;
		$emp->tipo = $request->tipo;
        $emp->kg = $request->kg;
			if($request->tipo==4){
			$emp->monto=$request->monto;
			$emp->descripcion=$request->descripcion;
			}
        $emp->fecha = $request->fecha;
		$emp->save();
		
			$dep=Deposito::find($request->registro);
			if($request->tipo==1){
			$dep->kgcilindro=$request->kg;
			}    
			if($request->tipo==2){
			$dep->kgsecado=$request->kg;
			}
			if($request->tipo==3){
			$dep->kgtrilla=$request->kg;		
			$dep->humedad=$request->humedad;
			}
			if($request->tipo==4){
			$dep->kgazul=($dep->kgazul+$request->kg);
			}
			$dep->update();
        return Redirect::to('depositoempresa');
	}
		    public function guardar(request $request)
	{       
	//dd($request);
		$socios = $request -> get('reg');
		$porcentaje = $request -> get('p');
		$idsocio= $request -> get('ids');
	    $cont = 0;
		            while($cont < count($socios)){
            $emp=new Porcentaje();		
			$emp->idregistro = $request->registro;
			$emp->idsocio = $idsocio[$cont];
			$emp->porcentaje = $porcentaje[$cont];
			$emp->kg = $request->kgtrilla;
			$emp->kgsocio =( $request->kgtrilla* ($porcentaje[$cont]/100));
			$emp->pendiente =( $request->kgtrilla* ($porcentaje[$cont]/100));
			$emp->save(); 
    $cont=$cont+1;
	}
					
        return Redirect::to('depositoempresa');
	}
		 public function salida(request $request)
	{       
		$emp= new Movcosecha;
		$emp->idregistro = $request->registro;
		$emp->tipo = $request->tipo;
        $emp->kg = $request->kg;
		$emp->monto=$request->monto;	
		$emp->descripcion=$request->descripcion;
		$emp->fecha = $request->fecha;
		$emp->save();
		$dep=Deposito::find($request->registro);
		$dep->kgazul=($dep->kgazul+$request->kg);
		$dep->update();
		$por=Porcentaje::find($request->idp);
		$por->pendiente=($por->pendiente-$request->kg);
		$por->update();
		
        return Redirect::to('depositodistribucion');
	}
		public function verinforme($id)
	{
		$deposito=Deposito::join('nominas as no','deposito.idnomina','=','no.idnomina')
		->join('empresas as em','em.idempresa','=','deposito.idempresa')
		->select('deposito.*','em.nombre','em.rif','no.idnomina','no.desde','no.hasta')
		->where('deposito.idregistro','=',$id)
		->first();
		$porcentaje=Porcentaje::join('socios as s','s.idsocio','=','porcentaje.idsocio')->where('idregistro','=',$id)->get();
		$registros=Movcosecha::where('idregistro','=',$id)->get();
		//
		return view('empresas.deposito.listagestion',["deposito"=>$deposito,"registros"=>$registros,"porcentaje"=>$porcentaje]);

	}
	    public function distribucion()
	{
		$distribucion=Porcentaje::join('deposito as dep','dep.idregistro','=','porcentaje.idregistro')
		->join('socios as so','so.idsocio','=','porcentaje.idsocio')
		->join('nominas as no','no.idnomina','=','dep.idnomina')
		->join('empresas as em','em.idempresa','=','dep.idempresa')
		->select('porcentaje.*','em.nombre','em.rif','no.idnomina','no.desde','no.hasta','so.nombre as socio','so.cedula')
		->where('porcentaje.porcentaje','>',0)
		->get();

	//	dd($distribucion);
		return view('empresas.distribucion.index',["distribucion"=>$distribucion]);   
	}
}
