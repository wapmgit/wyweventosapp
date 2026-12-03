<?php

namespace eventosys\Http\Controllers;
use eventosys\Empleados;
use eventosys\Cargos;
use eventosys\Planillas;
use eventosys\Nomina_asig;
use eventosys\Liquidacion;
use eventosys\Nomina_dedu;
use nomina\Http\Requests;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Redirect;
use DB;

class EmpleadosController extends Controller
{
	public function __construct()
    {
     $this->middleware('auth');
    }
    public function index()
	{
	$empleados=Empleados::join('cargos', 'cargos.idcargo','=','empleados.idcargo')
	->select('empleados.*','cargos.nombre as cargo')
	->get();
		return view('empleados.empleado.index',["empleados"=>$empleados]);

	}
    public function create()
	{
		$cargos=Cargos::all();
		return view('empleados.empleado.create')->with('cargos',$cargos);

	}
    public function store(request $request)
	{
		$mytime=Carbon::now('America/Caracas');
        $this->validate($request,[
            'nombre' => 'required', 
            'cedula' => 'required|integer',
            'apellido' => 'required'
        ]);
		$img="sinfoto.jpg";
		$empleado= new Empleados;
		$empleado->nombre = $request->nombre;
		$empleado->apellido = $request->apellido;
        $empleado->cedula = $request->cedula;
		$empleado->telefono = $request->telefono;
		$empleado->sexo = $request->sexo;
		$empleado->direccion = $request->direccion;
		$empleado->fnacimiento = $request->fecha_nacimiento;
		$empleado->fechaingreso = $request->fecha_ingreso;
		$empleado->fechaliquidacion = $request->fechaliquidacion;
		$empleado->idcargo = $request->cargo; 
			if(!empty($request->file('foto'))){
			$file = $request->file('foto');
			$img = $file->getClientOriginalName();		
        	\Storage::disk('local')->put($img, \File::get($file));
			}
		$empleado->foto=$img;
		$empleado->save();
		return Redirect::to('empleados');

	}
	public function edit($id)
	{	
		$cargos=Cargos::all();
		$empleado=Empleados::find($id);
			return view('empleados.empleado.edit',["empleado"=>$empleado,"cargos"=>$cargos]);
	}
	public function update(request $request)
	{
		$empleado=Empleados::find($request->id);
        $empleado->nombre=$request->get('nombre');
		$empleado->apellido=$request->get('apellido');
		$empleado->cedula=$request->get('cedula');
		$empleado->telefono=$request->get('telefono');
		$empleado->sexo=$request->get('sexo');
		$empleado->idcargo=$request->get('cargo');
		$empleado->direccion=$request->get('direccion');
		if(!empty($request->file('foto'))){
			$file = $request->file('foto');
			$img = $file->getClientOriginalName();		
        	\Storage::disk('local')->put($img, \File::get($file));
			$empleado->foto=$img;
			}
        $empleado->update();
		return Redirect::to('empleados');

	}
	public function ficha($id)
	{	
		$empleado=Empleados::join('cargos', 'cargos.idcargo','=','empleados.idcargo')
	->select('empleados.*','cargos.nombre as cargo')
	->where('idempleado','=',$id)
	->first();
	$regular=Planillas::join('nominas as no','no.idnomina','=','planillas.idnomina')
			->join('empresas as em','em.idempresa','=','no.idempresa')
			->join('empleados as emp','emp.idempleado','=','planillas.idempleado')
            ->select(DB::raw('sum(planillas.dias) as dias'),DB::raw('sum(planillas.totalempleado) as total'),DB::raw('sum(planillas.kg) as totalkg'),'em.nombre','no.cosecha')
            ->where('planillas.idempleado','=',$id)
            ->groupby('em.idempresa','no.cosecha')
            ->get();
	$asignacion=Nomina_asig::join('asignaciones as asg','asg.idasignacion','=','nomina_asig.idasignacion')
			->select(DB::raw('sum(nomina_asig.monto) as montoasig'),'asg.nombre')
			->where('nomina_asig.idempleado','=',$id)
			->groupBy('nomina_asig.idasignacion')
			->get();
	$deduccion=Nomina_dedu::join('deducciones as dedu','dedu.iddeduccion','=','nomina_dedu.iddeduccion')
			->select(DB::raw('sum(nomina_dedu.monto) as montodedu'),'dedu.nombre')
			->where('nomina_dedu.idempleado','=',$id)
			->groupBy('nomina_dedu.iddeduccion')
			->get();
	//dd($asignacion);
			return view('empleados.empleado.ficha',["empleado"=>$empleado,"regular"=>$regular,"asignacion"=>$asignacion,"deduccion"=>$deduccion]);
	} 
	public function validar(request $request){
		if($request->ajax()){
			$empleado=Empleados::where('cedula','=',$request->cedula)
			->select('nombre','apellido','cedula')
			->get();
			return response()->json($empleado);
		}
	}

}
