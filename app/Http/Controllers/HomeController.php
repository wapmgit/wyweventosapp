<?php

namespace eventosys\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use eventosys\Participantes;
use eventosys\event_Participantes;
use eventosys\Eventos;
use Carbon\Carbon;
use DB;

class HomeController extends Controller
{
    public function index()
    {
        return view('home');
    }
		public function addparticipante()
	{
			$evento=Eventos::where('estatus','=',0)
			->first();
		return view('participantes.registro.create')->with('evento',$evento);;

	}
		public function store(request $request)
	{
		
		$participantId = $request->input('participant_id');
		
		$resultado = DB::transaction(function () use ($request, $participantId) {
        $datos = [
            'nombres'      => strtoupper(trim($request->nombres)),
            'cedula'       => trim($request->cedula),
            'telefono'     => $request->telefono,
            'direccion'    => $request->direccion,
            'sexo'         => $request->sexo,
            'f_nacimiento' => $request->fecha_nacimiento,
        ];
			if (!empty($participantId)) {
				$participante = Participantes::findOrFail($participantId);
				$participante->update($datos);
			} else {
				// Respaldo por si ya existía la cédula sin haber pasado el ID
				$participante = Participantes::where('cedula', $datos['cedula'])->first();

				if ($participante) {
					$participante->update($datos);
				} else {
					$participante = Participantes::create($datos);
				}
			}	
	$evento=Eventos::where('estatus','=',0)
	->first();
	 $mytime=Carbon::now('America/Caracas');
	$act= new event_Participantes;
	$act->idevento=$evento->idevento;
	$act->idparticipante=$participante->idparticipante;
	$act->fecharegistro= $mytime->toDateTimeString();
	$act->presente=1;
	$act->save();
	
		return view('participantes.registro.registrado')
			->with('data',$participante)
			->with('evento',$evento);
        });
return $resultado;		

	}
public function validar(Request $request)
{
    if ($request->ajax()) {
        $empleado = Participantes::where('cedula', '=', $request->cedula)->first();

        if (!$empleado) {
            return response()->json([
                'existe' => false,
                'inscrito' => false,
                'empleado' => null,
                'inscrito_data' => null,
            ]);
        }

        // Verifica el nombre exacto de la columna en tu tabla (ej: idparticipante)
        $inscrito = event_Participantes::where('idparticipante', '=', $empleado->idparticipante)->first();

        return response()->json([
            'existe' => true,
            'inscrito' => (bool) $inscrito,
            'participante' => $empleado,
            'inscrito_data' => $inscrito,
        ]);
    }
}
	public function ficha($id)
	{	
	$data=explode("_",$id);
    $idp=$data[0];
    $ide=$data[1];

	$participante = Participantes::findOrFail($idp);
	$evento=Eventos::where('idevento','=',$ide)
	->first();
	return view('participantes.registro.registrado')
			->with('data',$participante)
			->with('evento',$evento);			
	} 
}
