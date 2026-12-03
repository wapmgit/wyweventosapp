<?php

namespace eventosys\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use eventosys\Nomina;
use eventosys\Planillas;
use eventosys\Nomina_asig;
use eventosys\Nomina_dedu;
use eventosys\Nomina_pago;
use DB;
use Illuminate\Support\Facades\Redirect;

class PlanillaController extends Controller
{	
    public function __construct()
    {
     $this->middleware('auth');
    }
    public function index()
	{
		$nomina=Nomina::join('empresas', 'empresas.idempresa','=','nominas.idempresa')
        ->select('nominas.*','empresas.nombre')
        ->where('nominas.estatus','=',"1")
        ->orderBy('nominas.idnomina','asc')
        ->get();
      //  dd($nomina);
		return view('nomina.planilla.lista',["nomina"=>$nomina]);

	}
    public function verplanilla(request $request)
	{   
    $asignacion=Nomina_asig::join('asignaciones','asignaciones.idasignacion','=','nomina_asig.idasignacion')->select('nomina_asig.monto','nomina_asig.idempleado','nomina_asig.idasignacion')->where('nomina_asig.idnomina','=',$request->id)->get();
    $nasig=Nomina_asig::join('asignaciones','asignaciones.idasignacion','=','nomina_asig.idasignacion')->where('nomina_asig.idnomina','=',$request->id)->select('asignaciones.nombrecorto','asignaciones.idasignacion')->groupby('nomina_asig.idasignacion')->get();
    $deduccion=Nomina_dedu::join('deducciones','deducciones.iddeduccion','=','nomina_dedu.iddeduccion')->select('nomina_dedu.monto','nomina_dedu.idempleado','nomina_dedu.iddeduccion')->where('nomina_dedu.idnomina','=',$request->id)->get();
    $ndedu=Nomina_dedu::join('deducciones','deducciones.iddeduccion','=','nomina_dedu.iddeduccion')->where('nomina_dedu.idnomina','=',$request->id)->select('deducciones.nombrecorto','deducciones.iddeduccion')->groupby('nomina_dedu.iddeduccion')->get();
    $nomina=Nomina::join('empresas','empresas.idempresa','=','nominas.idempresa')->where('nominas.idnomina','=',$request->id)->first();
    $planilla=Planillas::join('nominas','nominas.idnomina','=','planillas.idnomina')
        ->join('empresas', 'empresas.idempresa','=','nominas.idempresa')
        ->join('empleados','empleados.idempleado','=','planillas.idempleado')
        ->select('planillas.idplanilla','empleados.idempleado','empleados.nombre','empleados.apellido','empleados.cedula','planillas.dias','planillas.montodia','planillas.kg','planillas.subtotal','planillas.totalempleado','planillas.asignacion','planillas.deduccion','planillas.guarana','planillas.cambur','planillas.fumi','planillas.manteni')
        ->where('planillas.idnomina','=',$request->id)
        ->groupBy('planillas.idplanilla')
        ->get();
     //dd($planilla);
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
        return view('nomina.planilla.show',["resumenpago"=>$resumenpago,"resumenasignacion"=>$resumenasignacion,"resumendeduccion"=>$resumendeduccion,"nomina"=>$nomina,"asignacion"=>$asignacion,"nasig"=>$nasig,"deduccion"=>$deduccion,"ndedu"=>$ndedu,"planilla"=>$planilla]);
	}
    public function destroy(Request $request)
    {
        $pago=Nomina_pago::where('idnomina','=',$request->varidnomina)
        ->where('idempleado','=',$request->varidempleado)
        ->delete();
        //dd($request);
        $asig=Nomina_asig::where('idnomina','=',$request->varidnomina)
        ->where('idempleado','=',$request->varidempleado)
        ->delete();
        $asig=Nomina_dedu::where('idnomina','=',$request->varidnomina)
        ->where('idempleado','=',$request->varidempleado)
        ->delete();
        $asig=Planillas::where('idnomina','=',$request->varidnomina)
        ->where('idempleado','=',$request->varidempleado)
        ->delete();
        return Redirect::to('planilla?id='.$request->varidnomina);
    }
	    public function recibo(Request $request)
    {
		    $nomina=Nomina::join('empresas','empresas.idempresa','=','nominas.idempresa')
			->join('planillas as p','p.idnomina','=','nominas.idnomina')
			->join('empleados as em','em.idempleado','=','p.idempleado')
			->join('cargos as car','car.idcargo','=','em.idcargo')
			->select('empresas.idempresa','empresas.nombre as empresa','empresas.rif','empresas.direccion','empresas.telefono','empresas.representante','nominas.idnomina','nominas.desde','nominas.hasta','nominas.tasa','nominas.salariobs','p.*','em.nombre','em.apellido','em.cedula','em.fechaingreso','car.nombre as cargo')
			->where('nominas.idnomina','=',$request->nomina)
			->where('p.idempleado','=',$request->empleado)
			->first();
		//dd($nomina);
 return view('nomina.planilla.reciboplanilla',["nomina"=>$nomina]);
    }
}
