@extends ('layouts.admin')
@section ('contenido')
<div class="row"><?php $st=0; ?>
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<h4 align="center">{{$nomina->rif }} {{$nomina->empresa }}</h4>
		<h5 align="center">{{$nomina->direccion }}, {{$nomina->telefono }}</h5>
	</div>   
  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<h4 align="center">RECIBO DE PAGO NOMINA </h4>
		<p align="center">{{$nomina->idempresa }}-{{$nomina->idnomina }}-{{$nomina->idempleado }}-{{$nomina->idplanilla }}</p>
		<table width="100%" align="center" border="1">
		<tr><td colspan="2"><strong>Trabajador: </strong> {{$nomina->nombre}} {{$nomina->apellido}} </td><td><strong>Cedula:</strong> {{ $nomina->cedula }}</td><td><strong>Cargo:</strong> {{ $nomina->cargo }}</td><td><strong>Ingreso:</strong> {{ $nomina->fechaingreso }}</td>
		</tr>
		<tr><td><strong>Sueldo Mensual</strong> </td><td><strong>Sueldo Diario</strong> </td><td><strong>Desde</strong> </td><td><strong>Hasta</strong> </td><td><strong>Fecha Pago</strong> </td>
		</tr>
		<tr><?php $montodia=($nomina->salariobs/7);?>
		<td><?php   echo number_format(($nomina->salariobs*4), 2,',','.')." Bs"; ?></td>
		<td><?php   echo number_format(($nomina->salariobs/7), 3,',','.')." Bs"; ?></td>
		<td><?php echo date_format(date_create($nomina->desde),'d-m-Y'); ?></td>
		<td><?php echo date_format(date_create($nomina->hasta),'d-m-Y'); ?></td>
		<td><?php echo date_format(date_create($nomina->hasta),'d-m-Y'); ?></td>
		</tr>
		</table>    
	</div>        

	<div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
		<table width="100%" align="center" border="1">         
			<tr><td colspan="5"><strong>Conceptos Salariales</strong></td></tr>
			<tr><td><strong>Conceptos</strong></td><td><strong>Articulo</strong></td><td><strong>Bs./Dia</strong></td><td><strong>Dias</strong></td><td><strong>Monto</strong></td></tr>
			<tr><td>Dias Trabajados</td><td> 129</td><td> <?php   echo number_format(($montodia), 3,',','.')." Bs"; ?></td><td> {{$nomina->dias-2}}</td><td><?php   echo number_format((($nomina->dias-2)*$montodia), 3,',','.')." Bs"; ?></td></tr>
			<tr><td>Dias de Descanso</td><td>173</td><td> <?php   echo number_format(($montodia), 3,',','.')." Bs"; ?></td><td>2</td><td><?php   echo number_format(($montodia*2), 3,',','.')." Bs"; ?></td></tr>
			<tr><td>Dias Feriados</td><td>184</td><td><?php   echo number_format(($montodia*2), 3,',','.')." Bs"; ?></td><td>0</td><td>0</td></tr>         
			 <tr><td>Bono Nocturno</td><td>117</td><td></td><td></td><td></td></tr>
			 <tr><td>Cesta Tikect</td><td>117</td><td></td><td></td><td></td></tr>
			 <tr><td>Bonificacion</td><td></td><td></td><td></td><td><?php echo number_format((($nomina->totalempleado*$nomina->tasa)-$nomina->salariobs), 3,',','.')." Bs";?></td></tr>
			 <tr><td colspan="4" align="right"><strong>Subtotal:  </strong></td><td> <?php echo number_format(($nomina->totalempleado*$nomina->tasa), 3,',','.')." Bs";?></td></tr>
		</table>
	</div>
		<div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
		<table width="100%" align="center" border="1">  
	<tr><td colspan="5"><strong>Deducciones</strong></td></tr>		
			<tr><td><strong>Conceptos</strong></td><td><strong>Articulo</strong></td><td><strong>Bs./Dia</strong></td><td><strong>Dias</strong></td><td><strong>Monto</strong></td></tr>
			<tr><td>Seguro Social Obligatorio</td><td> 67</td><td> 4%</td><td> <?php   echo number_format((($montodia)*0.04), 3,',','.')." Bs"; ?></td><td><?php   echo number_format((($montodia)*0.04), 3,',','.')." Bs"; ?></td></tr>
			<tr><td>Perdida Involuntaria Empleo</td><td>67</td><td>0.50%</td><td> <?php   echo number_format((($montodia*2)*0.05), 3,',','.')." Bs"; ?></td><td><?php   echo number_format((($montodia*2)*0.05), 3,',','.')." Bs"; ?></td></tr>
			<tr><td>Fondo Ahorro Habitacional</td><td>30</td><td>1%</td><td><?php   echo number_format((($montodia*2)*0.01), 3,',','.')." Bs"; ?></td><td><?php   echo number_format((($montodia*2)*0.01), 3,',','.')." Bs"; ?></td></tr>         
			 <tr><td colspan="4" align="right"><strong>Subtotal:  </strong></td><td><?php $st=(($montodia)*0.04)+(($montodia*2)*0.05)+(($montodia*2)*0.01); echo number_format($st, 3,',','.')." Bs";?></td></tr>
			 <tr><td colspan="4" align="right"><strong>Total Pago:  </strong></td><td><?php  echo number_format((($nomina->totalempleado*$nomina->tasa)-$st), 3,',','.')." Bs";?></td></tr>
		</table>
	</div>

         <table width="80%" align="center">
          <tr height="80px"><td align="center"></td><td align="center"></td></tr>
<tr height="80px"><td align="center"><strong>{{ $nomina->representante }}</strong></td><td align="center">recibi conforme</td></tr>
 </table>        
                     <div class="col-lg-12 col-md-12 col-sm-6 col-xs-12">
                    <div class="form-group" align="center">
 <button type="button" id="imprimir" onclick="printdiv('areaimprimir');" class="btn btn-primary" data-dismiss="modal">Imprimir</button> 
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
		window.location="planillabs?id="+<?php echo $nomina->idnomina; ?>;
	  	document.body.innerHTML=originalcontenido;
  }
</script>
@endpush
@endsection