<?php

namespace eventosys\Http\Controllers;
use eventosys\Nomina;
use eventosys\Planillas;
use eventosys\Empleados;
use eventosys\deposito;

use Illuminate\Http\Request;
use nomina\Http\Requests;
use DB;

class ReportesController extends Controller
{
    public function index(request $request)
	{
     
        $corteHoy = date("Y-m-d");       
			if (($request->searchText)==NULL){$query=$query2= $corteHoy; 
           $query2 = date_create($query2);
            date_add($query2, date_interval_create_from_date_string('1 day'));
            $query2=date_format($query2, 'Y-m-d'); }
            else {
                $query=trim($request->get('searchText'));
                $query2=trim($request->get('searchText2'));
            }
     //esto es pruaba
	    $nomina=nomina::join('planillas as pl','pl.idnomina','=','nominas.idnomina' )
        ->join('empresas as emp','emp.idempresa','=','nominas.idempresa')
    	->select('emp.nombre','nominas.*',DB::raw('count(pl.idempleado) as templeados'),DB::raw('SUM(pl.kg) as tkg'),DB::raw('sum(pl.dias) as tdias'),DB::raw('sum(pl.asignacion) as tasg'),DB::raw('sum(pl.deduccion) as tdedu'))
        ->where('desde','=',$query)
		->where('hasta','=',$query2)
        ->where('nominas.estatus','=',1)
		->groupBY('nominas.idnomina')
        ->get();  
  // dd($nomina);
		return view('reportes.nomina.index',["nomina"=>$nomina,"searchText2"=>$query2,"searchText"=>$query]);

	}
    public function listaempleado(){
        $empleados=Empleados::join('cargos', 'cargos.idcargo','=','empleados.idcargo')
        ->select('empleados.*','cargos.nombre as cargo',DB::raw('period_diff( date_format( curdate( ) , "%y%m" ) , date_format( empleados.fnacimiento, "%y%m" ) ) AS edad'))
        ->get();
       // dd($empleados);
            return view('reportes.empleados.index',["empleados"=>$empleados]);
    }

}
