@extends ('layouts.admin')
@section ('contenido')
<?php $acump=0; ?>
<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<h3>Resumen de Prestamos </h3>
	</div>
<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<div class="table-responsive">
			<table id="empleado" class="table table-bordered">
				<thead class="">	
					<th>Empleado</th>			
					<th>Fecha</th>
                    <th>Dias</th>
					<th>Monto </th>
					<th>Referencia</th> 
				</thead>
				<tbody>
               @foreach ($datos as $cat) <?php $acump=$acump+$cat->monto;?>
				<tr>
					<td>{{ $cat->nombre}} {{ $cat->apellido}}</td>
					<td><?php echo date("d-m-Y h:m:s",strtotime($cat->creado)); ?></td>
					<td>{{ $cat->dias}}</td>
					<td>{{ $cat->monto}} $</td>
					<td>{{ $cat->referencia}}</td>
				</tr>
				@endforeach
			</tbody>
			<tfoot><th colspan="3"> Total: </th><th><?php echo $acump." $";?></th><th></th></tfoot>
			</table>
		</div>
		
	</div>
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
    <button type="button" id="imprimir" onclick="printdiv('areaimprimir');" class="btn btn-primary" data-dismiss="modal">Imprimir</button> 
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
	  	window.location="{{route('reporteprestamo')}}";
	  	document.body.innerHTML=originalcontenido;
  }
</script>
@endpush