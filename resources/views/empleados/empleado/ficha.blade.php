@extends ('layouts.admin')
@section ('contenido')

<div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="table-responsive">
                    <h3 align="center">FICHA LABORAL DEL EMPLEADO</h3>
                </div>       
        </div>
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
            <label>Nombre y Apellido: {{$empleado->nombre}} {{$empleado->apellido}}</label>
            <label>Fecha de Nacimiento: {{$empleado->fnacimiento}}</label></br>
        </div>
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
            <label>Cedula: {{$empleado->cedula}}</label><br>
            <label>Sexo: {{$empleado->sexo}} <?php            
                $fnacimiento= $empleado->fnacimiento;
			   $diasactual=date("Y-m-d");
			   $edad_diff =date_diff(date_create($fnacimiento),date_create($diasactual)); 
               echo "Edad: ".$edad_diff->format('%y'); ?></label></br>
            <label>Fecha Ingreso: {{$empleado->fechaingreso}}</label>
        </div>
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
             <label>Telefeno: {{$empleado->telefono}}</label><br>
             <label>Direccion: {{$empleado->direccion}}</label></br>
             <label>Cargo: {{$empleado->cargo}}</label>
        </div>
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
            <label><img src="{{ asset('/img/empleados/'.$empleado->foto)}}" height="90px" width="100px" ></label>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
            <table class="table table-striped table-bordered table-condensed table-hover" ><tr><td colspan="3" align="center"><strong>Trabajo Regular</strong></td></tr>
                <tr><td>Empresa</td><td>dias</td><td>Monto</td></tr>
                <?php $acumdr=$acumtr=0; ?>
                @foreach ($regular as $re)
                <?Php if($re->cosecha==0){ $acumdr=$acumdr+$re->dias; $acumtr=$acumtr+$re->total;?> 
                <tr><td>{{$re->nombre}}</td><td>{{$re->dias}}</td><td> <?php echo number_format($re->total, 2,',','.');?></td></tr>
                <?php } ?>
                @endforeach
                <tr><td>Total</td><td><?php echo $acumdr; ?></td><td><?php echo number_format($acumtr, 2,',','.');?></td></tr>
            </table>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
        <table class="table table-striped table-bordered table-condensed table-hover" ><tr><td colspan="4" align="center"><strong>Trabajo Cosecha</strong></td></tr>
                <tr><td>Empresa</td><td>dias</td><td>Kg</td><td>Monto</td></tr>
                <?php $acumdc=$acumtc=$acumkg=$acumtc=0;?>
                @foreach ($regular as $re)
                <?Php if($re->cosecha==1){ $acumdc=$acumdc+$re->dias; $acumkg=$acumkg+$re->totalkg; $acumtc=$acumtc+$re->total;?>
                <tr><td>{{$re->nombre}}</td><td>{{$re->dias}}</td><td>{{$re->totalkg}}</td><td><?php echo number_format($re->total, 2,',','.');?></td></tr>
                <?php } ?>
                @endforeach
                <tr><td>Total</td><td><?php echo $acumdc; ?></td><td><?php echo $acumkg; ?></td><td><?php echo number_format($acumtc, 2,',','.');?></td></tr>
            </table>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
            <table class="table table-bordered " ><tr><td colspan="4" align="center"><strong>Asignaciones</strong></td></tr>
                <tr><td>nombre</td><td>Monto</td></tr>
                <?php $acumta=0;?>
                @foreach ($asignacion as $asg)
                <?Php $acumta=$acumta+$asg->montoasig;?>
                <tr><td>{{$asg->nombre}}</td><td><?php echo number_format($asg->montoasig, 2,',','.');?></td></tr>
                @endforeach
                <tr><td>Total</td><td><?php echo number_format($acumta, 2,',','.');?></td></tr>
            </table>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
            <table class="table table-bordered " ><tr><td colspan="4" align="center"><strong>Deducciones</strong></td></tr>
                <tr><td>nombre</td><td>Monto</td></tr>
                <?php $acumtd=0;?>
                @foreach ($deduccion as $dedu)
                <?Php $acumtd=$acumtd+$dedu->montodedu;?>
                <tr><td>{{$dedu->nombre}}</td><td><?php echo number_format($asg->montodedu, 2,',','.');?></td></tr>
                @endforeach
                <tr><td>Total</td><td><?php echo number_format($acumtd, 2,',','.');?></td></tr>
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
	  	window.location="{{route('empleados')}}";
	  	document.body.innerHTML=originalcontenido;
  }
</script>

@endpush
         
@endsection