<?php

namespace eventosys\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Carbon\Carbon;
use eventosys\Nomina;
use eventosys\Empresas;
use eventosys\Empleados;
use eventosys\Planillas;
use eventosys\Nomina_asig;
use eventosys\Nomina_dedu;
use eventosys\Nomina_pago;
use eventosys\Asignaciones;
use eventosys\Prestamos;
use eventosys\Deducciones;
use eventosys\deposito;
use eventosys\Mediospago;
use Auth;
use DB;

class NominaController extends Controller
{
    public function __construct()
    {
     $this->middleware('auth');
    }
    public function index()
	{
		$nomina=Nomina::join('empresas', 'empresas.idempresa','=','nominas.idempresa')
        ->select('nominas.*','empresas.nombre')
        ->where('nominas.estatus','=',"0")
        ->get();
       // dd($nomina);
		return view('nomina.nomina.index',["nomina"=>$nomina]);

	}
    public function create()
	{
        $empresa=Empresas::where('estatus','=',0)->get();
		return view('nomina.nomina.create')->with('empresas',$empresa);

	}
    public function store(request $request)
	{  
        function add_ceros($numero) {
        $digitos=strlen($numero);
          $recibo=" ";
          for ($i=0;$i<8-$digitos;$i++){
            $recibo=$recibo."0";
          }
        return $insertar_ceros = $recibo.$numero;
        };
        $query=trim($request->hasta);
        $query = date_create($query);  
        date_add($query, date_interval_create_from_date_string('1 day'));
        $query=date_format($query, 'Y-m-d');
        if(!empty($request->cosecha)){$cosecha=$request->cosecha;}else{$cosecha=0;}
        $upt=Empresas::find($request->empresa);
        $upt->estatus= 1;
        $upt->ultnomina= $query;
        $upt->cont= ($upt->cont+1);
        $upt->update();
		$emp= new Nomina;
		$emp->idempresa = $request->empresa;
        $emp->documento = add_ceros($upt->cont);
        $emp->cosecha = $cosecha;
		$emp->estatus = 0;
        $emp->monto = 0;
        $emp->semana = 0;
        $emp->year = date('Y');
        $emp->desde = $request->desde;
        $emp->hasta = $request->hasta;
        $emp->tasa = $request->tasa;
        $emp->salariobs = $request->salariobs;
        $emp->preciokg = $request->vkg;
        $emp->obs = $request->observacion;
        $mytime=Carbon::now('America/Caracas');
        $emp->creado=$mytime->toDateTimeString();
        $emp->user=Auth::user()->name;
		$emp->save();

        return Redirect::to('nomina');
	}
    public function cargarplanilla(request $request)
	{
        $asignaciones=Asignaciones::all();
        $deducciones=Deducciones::all();
        $medios=Mediospago::all();
        $empleados=Empleados::join('cargos','cargos.idcargo','=','empleados.idcargo')->leftjoin('prestamos','prestamos.idempleado','=','empleados.idempleado')
        ->select('empleados.nombre as empleado','empleados.apellido','empleados.idempleado','cargos.nombre as cargo','cargos.salario','prestamos.idprestamo','prestamos.monto')->get(); 
        $nomina=Nomina::join('empresas','empresas.idempresa','=','nominas.idempresa')->where('nominas.idnomina','=',$request->id)
      ->select('empresas.*','nominas.*','nominas.estatus as condicion')->first();
	  $planilla=Planillas::join('nominas','nominas.idnomina','=','planillas.idnomina')
        ->join('empresas', 'empresas.idempresa','=','nominas.idempresa')
        ->join('empleados','empleados.idempleado','=','planillas.idempleado')
        ->select('planillas.idplanilla','empleados.idempleado','empleados.nombre','empleados.apellido','empleados.cedula','planillas.dias','planillas.montodia','planillas.kg','planillas.subtotal','planillas.totalempleado','planillas.asignacion','planillas.deduccion')
        ->where('planillas.idnomina','=',$request->id)
        ->groupBy('planillas.idplanilla')
        ->get();
       // dd($planilla);
        return view('nomina.planilla.index',["empleados"=>$empleados,"nomina"=>$nomina,"asignaciones"=>$asignaciones,"deducciones"=>$deducciones,"medios"=>$medios,"planilla"=>$planilla]);
	}
	    public function cargarplanillabs(request $request)
	{   
	//dd($request->id);
    $asignacion=Nomina_asig::join('asignaciones','asignaciones.idasignacion','=','nomina_asig.idasignacion')->select('nomina_asig.monto','nomina_asig.idempleado','nomina_asig.idasignacion')->where('nomina_asig.idnomina','=',$request->id)->get();
    $nasig=Nomina_asig::join('asignaciones','asignaciones.idasignacion','=','nomina_asig.idasignacion')->where('nomina_asig.idnomina','=',$request->id)->select('asignaciones.nombrecorto','asignaciones.idasignacion')->groupby('nomina_asig.idasignacion')->get();
    $deduccion=Nomina_dedu::join('deducciones','deducciones.iddeduccion','=','nomina_dedu.iddeduccion')->select('nomina_dedu.monto','nomina_dedu.idempleado','nomina_dedu.iddeduccion')->where('nomina_dedu.idnomina','=',$request->id)->get();
    $ndedu=Nomina_dedu::join('deducciones','deducciones.iddeduccion','=','nomina_dedu.iddeduccion')->where('nomina_dedu.idnomina','=',$request->id)->select('deducciones.nombrecorto','deducciones.iddeduccion')->groupby('nomina_dedu.iddeduccion')->get();
    $nomina=Nomina::join('empresas','empresas.idempresa','=','nominas.idempresa')
	->where('nominas.idnomina','=',$request->id)
	->select('empresas.*','nominas.*','nominas.estatus as condicion')->first();
    $planilla=Planillas::join('nominas','nominas.idnomina','=','planillas.idnomina')
        ->join('empresas', 'empresas.idempresa','=','nominas.idempresa')
        ->join('empleados','empleados.idempleado','=','planillas.idempleado')
        ->select('planillas.idplanilla','empleados.idempleado','empleados.nombre','empleados.apellido','empleados.cedula','planillas.dias','planillas.montodia','planillas.kg','planillas.subtotal','planillas.totalempleado','planillas.asignacion','planillas.deduccion')
        ->where('planillas.idnomina','=',$request->id)
        ->groupBy('planillas.idplanilla')
        ->get();
     //dd($nomina);
    $resumenasignacion=Nomina_asig::join('asignaciones as asg','asg.idasignacion','=','nomina_asig.idasignacion')
            ->select(DB::raw('sum(nomina_asig.monto) as montoasig'),'asg.nombrecorto','asg.nombre')
            ->where('nomina_asig.idnomina','=',$request->id)
            ->groupby('nomina_asig.idasignacion')
            ->get();
    $resumendeduccion=Nomina_dedu::join('deducciones as dedu','dedu.iddeduccion','=','nomina_dedu.iddeduccion')
            ->select(DB::raw('sum(nomina_dedu.monto) as montodedu'),'dedu.nombrecorto','dedu.nombre')
            ->where('nomina_dedu.idnomina','=',$request->id)
            ->groupby('nomina_dedu.iddeduccion')
            ->get();
    $resumenpago=Nomina_pago::join('mediospago as mp','mp.idmediopago','=','nomina_pago.idpago')
            ->select(DB::raw('sum(nomina_pago.monto) as montopago'),DB::raw('sum(nomina_pago.total) as totalpago'),'mp.nombre')
            ->where('nomina_pago.idnomina','=',$request->id)
            ->groupby('nomina_pago.idpago')
            ->get();
        return view('nomina.planilla.showbs',["resumenpago"=>$resumenpago,"resumenasignacion"=>$resumenasignacion,"resumendeduccion"=>$resumendeduccion,"nomina"=>$nomina,"asignacion"=>$asignacion,"nasig"=>$nasig,"deduccion"=>$deduccion,"ndedu"=>$ndedu,"planilla"=>$planilla]);
	}
    public function almacenaregistro(request $request){
          if($request->ajax()){
        $emp= new Planillas;
		$emp->idnomina = $request->idnomina;
		$emp->idempleado =  $request->idempleado;
        $emp->dias =  $request->dias;
        $emp->montodia =  $request->montodia;
        $emp->kg =  $request->kg;
        $emp->subtotal = $request->subtab1;
        $emp->asignacion = $request->totalasignacion;
        $emp->deduccion = $request->totaldeduccion;
        $emp->totalempleado=$request->totalpago;
        $emp->guarana=$request->guar;
        $emp->cambur=$request->camb;
        $emp->fumi=$request->fumi;
        $emp->manteni=$request->mant;
		$emp->save();
		if($request->totalasignacion>0){
        $asig=$request->get('pasignacion');
        $montoasig=$request->get('pmontoasignacion');
        $conta=0; 
        while($conta < count($asig)){
            $asignacion=new Nomina_asig;
            $asignacion->idnomina=$request->idnomina;
            $asignacion->idempleado=$request->idempleado;
            $asignacion->idasignacion=$asig[$conta];
            $asignacion->monto=$montoasig[$conta];
            $asignacion->save();
            $conta=$conta+1;
        }    
		}
		if($request->totaldeduccion>0){
        $dedu=$request->get('pdeduccion');
        $montodedu=$request->get('pmontodeduccion');
        $contd=0; 
        while($contd < count($dedu)){
            $deduccion=new Nomina_dedu;
            $deduccion->idnomina=$request->idnomina;
            $deduccion->idempleado=$request->idempleado;
            $deduccion->iddeduccion=$dedu[$contd];
            $deduccion->monto=$montodedu[$contd];
            if(($request->idprestamo>0)&&($dedu[$contd]==6)){ 
                $pres=Prestamos::find($request->idprestamo);
                $pres->monto=($pres->monto-$montodedu[$contd]);
                $pres->update();
            }
            $deduccion->save();
            $contd=$contd+1;
        }
		}
        $pago=$request->get('ppago');
        $montopago=$request->get('pmontopago');
        $montototal=$request->get('ptotal');
        $contp=0;
        while($contp < count($pago)){
            $pagos=new Nomina_pago;
            $pagos->idnomina=$request->idnomina;
            $pagos->idempleado=$request->idempleado;
            $pagos->idpago=$pago[$contp];
            $pagos->monto=$montopago[$contp];
            $pagos->total=$montototal[$contp];
            $pagos->save();
            $contp=$contp+1;
        }
        $planilla=Planillas::join('empleados','empleados.idempleado','=','planillas.idempleado')
        ->select('empleados.nombre','empleados.apellido','empleados.idempleado','empleados.cedula','planillas.idplanilla','planillas.dias','planillas.montodia','planillas.kg','planillas.subtotal','planillas.asignacion','planillas.deduccion','planillas.totalempleado')
        ->orderby('idplanilla','desc')
        ->first();

        return response()->json($planilla);
         }
  //   return Redirect::to('planilla?id='.$request->idnomina);
    }
    public function registronomina(request $request)
	{
	//	dd($request);
 
        $nom=Nomina::find($request->get('pidnomina'));   
        $idempresa=$nom->idempresa;
        $nom->monto=$request->get('ptemple');
        $nom->tkg=$request->get('ptkg');
        $nom->estatus='1';
        $nom->update();
		
        $empresa=Empresas::find($idempresa);
        $empresa->estatus=0;
        $empresa->update();
 if($nom->cosecha==1){
		    $dep=new deposito;
            $dep->idnomina=$request->get('pidnomina');
            $dep->idempresa=$idempresa;
			$dep->kgpulpa=$request->get('ptkg');
            $dep->save();
 }
        return Redirect::to('nomina');
	}
	    public function anularnomina(request $request)
	{
		//dd($request);
 
        $nom=Nomina::find($request->get('id'));   
        $idempresa=$nom->idempresa;
        $nom->estatus=2;
        $nom->tkg=0;
        $nom->cosecha=0;
        $nom->update();
		
        $empresa=Empresas::find($idempresa);
        $empresa->estatus=0;
        $empresa->cont=($empresa->cont-1);
        $empresa->update();
        return Redirect::to('nomina');
	}
}

//