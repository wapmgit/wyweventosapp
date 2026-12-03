@extends ('layouts.admin')
@section ('contenido')
<?php $acump=0; ?>
<div id="areaimprimir">
<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
	<table  class="table table-bordered">
	<tr><td colspan="2"><strong>Empresa</strong></td><td><strong>Rif</strong></td><td><strong>Desde</strong></td><td><strong>Hasta</strong></td><td><strong>Ped</strong></td></tr>
	<tr><td colspan="2">{{$deposito->nombre}}</td><td>{{$deposito->rif}}</td><td>{{$deposito->desde}}</td><td>{{$deposito->hasta}}</td><td><?php   echo number_format(($deposito->kgpulpa/$deposito->kgtrilla), 3,',','.'); ?></td></tr>
		<tr><td><strong>Kg. Pulpa</strong></td><td><strong>Kg Cilindro</strong></td><td><strong>Kg Secado</strong></td><td><strong>Kg Trilla</strong></td><td><strong>Kg Salida</strong></td><td><strong>Humedad</strong></td></tr>
		<tr><td>{{$deposito->kgpulpa}}</td><td>{{$deposito->kgcilindro}}</td><td>{{$deposito->kgsecado}}</td><td>{{$deposito->kgtrilla}}</td><td>{{$deposito->kgazul}}</td><td><strong>{{$deposito->humedad}}</strong></td></tr>
	</table>
	</div>
<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<div class="table-responsive">
			<table id="empleado" class="table table-bordered">
				<thead class="">	
					<th>Accion</th>			
					<th>Kg</th>
					<th>Monto</th>
                    <th>Descripcion</th>
                    <th>Fecha</th>
				</thead>
				<tbody><?php $acum=0;  $tipo=0; ?>
               @foreach ($registros as $cat) <?php $acum++;
			   if($cat->tipo==1){$tipo="Cilindrada";}if($cat->tipo==2){$tipo="Secado";}if($cat->tipo==3){$tipo="Trilla";}if($cat->tipo==4){$tipo="Salida";}
               ?>
				<tr>
					<td><?php echo $tipo; ?></td>
					<td>{{ $cat->kg}}</td>
					<td>{{ $cat->monto}}</td>
					<td>{{ $cat->descripcion}}</td>
					<td><?php echo date("d-m-Y",strtotime($cat->fecha)); ?></td>
				</tr>
				@endforeach
			</tbody>
			<tfoot></tfoot>
			</table>
		</div>
		
	</div>
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<div class="table-responsive">
			<table id="empleado" class="table table-bordered">
				<thead class="">	
					<th>Cedula</th>			
					<th>Socio</th>			
					<th>Porcentaje</th>
					<th>Kg</th>
					<th>Pend.</th>
				</thead>
				<tbody><?php $acum=0;  $tipo=0; ?>
               @foreach ($porcentaje as $por) <?php $acum++;
               ?>
				<tr>
					<td>{{ $por->cedula}}</td>
					<td>{{ $por->nombre}}</td>
					<td>{{ $por->porcentaje}}</td>
					<td>{{ $por->kgsocio}}</td>
					<td>{{ $por->pendiente}}</td>
				</tr>
				@endforeach
			</tbody>
			<tfoot></tfoot>
			</table>
		</div>
		
	</div>
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
    <button type="button" id="imprimir" class="btn btn-primary" data-dismiss="modal" onclick="printdiv('areaimprimir');">Imprimir</button> 
	</div>
	</div>
@endsection
@push ('scripts')
<script>
  function printdiv(divname){
		document.getElementById('imprimir').style.display="none";
	 	var printcontenido =document.getElementById(divname).innerHTML;
		var originalcontenido = document.body.innerHTML;
		document.body.innerHTML =printcontenido;
	  	window.print();
	  	window.location="{{route('depositoempresa')}}";
	  	document.body.innerHTML=originalcontenido;
  }
</script>
@endpush