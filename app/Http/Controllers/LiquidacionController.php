<?php

namespace eventosys\Http\Controllers;

use Illuminate\Http\Request;
use eventosys\Liquidacion;
use eventosys\Empleados;
use eventosys\Planillas;
use eventosys\Nomina;
use Carbon\Carbon;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Redirect;
use DB;

class LiquidacionController extends Controller
{
	public function __construct()
    {
     $this->middleware('auth');
    }
    public function index()
	{
	$empleados=liquidacion::join('empleados as em', 'liquidacion.idempleado','=','em.idempleado')
	->get();
		return view('empleados.liquidacion.index',["empleados"=>$empleados]);

	}
	    public function create()
	{
		$empleados=empleados::join('cargos as c','empleados.idcargo','=','c.idcargo')
		->select('empleados.idempleado','empleados.nombre','empleados.apellido','c.nombre as cargo')
		->get();
		return view('empleados.liquidacion.create')->with('empleados',$empleados);

	}
	   public function store(request $request)
	{
		//dd($request);
		$mytime=Carbon::now('America/Caracas');
		$emp=explode("_",$request->empleado);
		$id=$emp[0];
		$datos= new Liquidacion;
		$datos->idempleado = $id;
		$datos->dias = $request->dias;
        $datos->meses = $request->meses;
		$datos->desde = $request->desde;
		$datos->hasta = $request->hasta;
		$datos->tasig = $request->asig;
		$datos->tdedu = $request->dedu;
		$datos->montoacum = $request->acum;
		$datos->montoliquidacion = $request->liqui;
		$datos->fecha = $mytime->toDateTimeString();
		$datos->save();
		$empleado=Empleados::find($id);
        $empleado->fechaliquidacion=$mytime->toDateTimeString();
		$empleado->update();
		return Redirect::to('liquidacion');

	}
		public function consultar(request $request){
		if($request->ajax()){
				$emp=explode("_",$request->empleado);
				$id=$emp[0];
			$empleado=Empleados::where('idempleado','=',$id)
			->select('fechaliquidacion')
			->first();
			
			$x=Planillas::join('nominas as no','no.idnomina','planillas.idnomina')
			->select('no.desde','no.hasta')
			  ->where('planillas.idempleado','=',$id)
			   ->where('no.desde','>',$empleado->fechaliquidacion)	
			   ->orderby('no.desde','asc')
			  ->get();
			  
			  $datos=Planillas::join('nominas as no','no.idnomina','planillas.idnomina')
			  ->select(DB::raw('sum(planillas.dias) as dias'),DB::raw('sum(planillas.totalempleado) as total'),DB::raw('sum(planillas.asignacion) as asig'),DB::raw('sum(planillas.deduccion) as dedu'))
			  ->where('planillas.idempleado','=',$id)
			  ->where('no.desde','>',$empleado->fechaliquidacion)			
				->get();
			return response()->json([$datos,$x]);
		}
	}
		public function ficha($id)
	{	
		$data=Liquidacion::find($id);
		$idempleado=$data->idempleado;
		$fecha=$data->fecha;	  
		$empleado=Liquidacion::join('empleados as em', 'em.idempleado','=','liquidacion.idempleado')
		->join('cargos as c','em.idcargo','=','c.idcargo')
		->select('em.*','liquidacion.*','c.nombre as cargo')
				->where('liquidacion.idliquidacion','=',$id)
				->first();
			return view('empleados.liquidacion.ficha',["empleado"=>$empleado]);
	}
}
