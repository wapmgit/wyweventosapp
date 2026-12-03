<?php

namespace eventosys\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Carbon\Carbon;
use eventosys\Prestamos;

class PrestamosController extends Controller
{
    	public function __construct()
    {
     $this->middleware('auth');
    }
    public function store(request $request)
	{
        $this->validate($request,[
            'monto' => 'required', 
            'idempleado' => 'required'
        ]);
        
		$emp= new Prestamos;
		$emp->idempleado = $request->idempleado;
		$emp->dias = $request->dias;
        $emp->monto = $request->monto;
        $emp->referencia = $request->referencia;
        $mytime=Carbon::now('America/Caracas');
        $emp->creado = $mytime->toDateTimeString();
        $emp->montop = $request->monto;
		$emp->save();
        return Redirect::to('empleados');
	}
    public function prestamo()
	{   
        $datos=Prestamos::join('empleados as emp','emp.idempleado','=','prestamos.idempleado')
        ->where('prestamos.monto','>',0)->get();
		return view('prestamo.index',["datos"=>$datos]);
	}
}
