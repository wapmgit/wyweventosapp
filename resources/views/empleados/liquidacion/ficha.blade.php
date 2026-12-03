@extends ('layouts.admin')
@section ('contenido')

<div class="row" id="areaimprimir">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="table-responsive">
                    <h3 align="center">LIQUIDACION EMPLEADO</h3>
                </div>       
        </div>
		  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<h4 align="center">RECIBO </h4>
		<table width="100%" align="center" border="1">
		<tr height="30px">
		<td colspan="2"><strong>Trabajador: </strong> {{$empleado->nombre}} {{$empleado->apellido}} </td>
		<td><strong>Cedula:</strong> {{ $empleado->cedula }}</td>
		<td><strong>Telefono:</strong> {{$empleado->telefono}}</td>
		<td><strong>Sexo:</strong>  {{$empleado->sexo}}</td>
		</tr>
		<tr  height="30px"><td colspan="2"><strong>Direccion: </strong> {{$empleado->direccion}}</td>
		<td><strong>Edad:</strong> <?php $fnacimiento= $empleado->fnacimiento;
			   $diasactual=date("Y-m-d");
			   $edad_diff =date_diff(date_create($fnacimiento),date_create($diasactual)); 
               echo $edad_diff->format('%y'); ?> </td>
		<td><strong>Cargo:</strong> {{ $empleado->cargo }}</td>
		<td><strong>Ingreso:</strong>  <?php echo date_format(date_create($empleado->fechaingreso),'d-m-Y'); ?></td>
		</tr>
		<tr  height="30px"><td><strong>Dias Laborados: </strong> {{ $empleado->dias }}</td>
		<td><strong>Meses: </strong> {{ $empleado->meses }}</td>
		<td><strong>Asignaciones: </strong>  {{ $empleado->tasig }}</td>
		<td><strong>Deducciones: </strong> {{ $empleado->tdedu }}</td>
		<td><strong>Fecha Liquidacion: </strong>  <?php echo date_format(date_create($empleado->fecha),'d-m-Y'); ?></td>
		</tr>
		</table>    
	</div>  
	  <div class="col-lg-12 col-md-12 csol-sm-6 col-xs-12"></br>
		<table width="100%" align="center" border="0">
		<tr  height="50px"><td colspan="2" align="center"> <strong> Monto Liquidacion:</strong>  {{$empleado->montoliquidacion}} $</td>	
		</tr>

		<tr height="80px"><td align="center"> Sello</td>	<td align="center"> Conforme</td>
		</tr>
		</table>
		</div>
        <div class="col-lg-12 col-md-12 csol-sm-6 col-xs-12">
            <div class="form-group" align="center">
                <button type="button" id="imprimir" class="btn btn-primary" onclick="printdiv('areaimprimir');" data-dismiss="modal">Imprimir</button>
                            <!---  <a href="/reportes/excel/inventariofisico"><button class="btn btn-warning">TXT</button></a> --->
            </div>
        </div>

</div>

@push ('scripts')
<script>
  function printdiv(divname){
		document.getElementById('imprimir').style.display="none";
	 	var printcontenido =document.getElementById(divname).innerHTML;
		var originalcontenido = document.body.innerHTML;
		document.body.innerHTML =printcontenido;
	  	window.print();
	  	window.location="{{route('liquidacion')}}";
	  	document.body.innerHTML=originalcontenido;
  }
</script>

@endpush
         
@endsection