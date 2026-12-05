@extends ('layouts.admin')
@section ('contenido')
<?php $acump=0; ?>
<div id="areaimprimir">
<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<h3>Lista de Participantes </h3>
	</div>
<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<div class="table-responsive">
			<table id="empleado" class="table table-bordered">
				<thead class="">	
					<th>Participante</th>			
					<th>Cedula</th>
					<th>Telefono</th>
                    <th>Fecha de Nacimiento</th>
					<th>Edad </th>
					<th>sexo</th>
					<th>Direccion</th>
					<th>Fecha Registro</th> 
				</thead>
				<tbody><?php $acum=0; $fnacimiento="";?>
               @foreach ($lista as $cat) <?php $acum++; 
			   $fnacimiento= $cat->f_nacimiento;
			   $diasactual=date("Y-m-d");
			   $edad_diff =date_diff(date_create($fnacimiento),date_create($diasactual));
				?>
					<tr>
					<td>{{ $cat->nombres}}</td>
					<td>{{ $cat->cedula}}</td>
					<td>{{ $cat->telefono}}</td>
					<td><?php echo date("d-m-Y",strtotime($cat->f_nacimiento)); ?></td>
					<td><?php echo $edad_diff->format('%y'); ?></td>
					<td>{{$cat->sexo}}</td>
					<td>{{ $cat->direccion}}</td>
					<td><?php echo date("d-m-Y",strtotime($cat->fecharegistro)); ?></td>
				</tr>
				@endforeach
				</tbody>
				<tfoot><th colspan="3"> Total: </th><th><?php echo $acum." Participantes";?></th>
				<th colspan="4"></th></tfoot>
			</table>
		</div>
		
	</div>
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
    <button type="button" id="imprimir" class="btn btn-primary"  onclick="printdiv('areaimprimir');" data-dismiss="modal">Imprimir</button> 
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
	  	window.location="{{route('reportparticipantes')}}";
	  	document.body.innerHTML=originalcontenido;
  }
</script>
@endpush