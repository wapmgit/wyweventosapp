<?php

namespace eventosys\Http\Controllers;
use eventosys\Nomina;
use eventosys\Planillas;
use eventosys\Empleados;
use eventosys\deposito;
use eventosys\Eventos;
use eventosys\Participantes;
use eventosys\event_Participantes;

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
    public function listaparticipantes(){
			$evento=Eventos::where('estatus','=',0)
			->first();
        $lista=Participantes::join('evento_participante as ep', 'ep.idparticipante','=','participantes.idparticipante')
        ->select('participantes.*','ep.fecharegistro',DB::raw('period_diff( date_format( curdate( ) , "%y%m" ) , date_format( participantes.f_nacimiento, "%y%m" ) ) AS edad'))
        ->where('ep.idevento',$evento->idevento)
		->groupby('ep.idparticipante')
		->orderby('nombres','asc')
		->get();
      // dd($lista);
            return view('reportes.participantes.index',["lista"=>$lista]);
    }
    public function reportevento(){
$evento = DB::table('eventos as e')
    ->leftJoin('evento_participante as p', 'e.idevento', '=', 'p.idevento')
    ->select('e.*', DB::raw('COUNT(p.idparticipante) as total_participantes'))
    ->groupBy('e.idevento')
    ->get();
      // dd($evento);
            return view('reportes.eventos.index',["evento"=>$evento]);
    }
}
