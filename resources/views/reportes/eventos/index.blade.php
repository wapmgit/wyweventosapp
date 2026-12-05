@extends ('layouts.admin')
@section ('contenido')
<?php $acump=0; ?>
<div id="areaimprimir">
<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<h3>Eventos </h3>
	</div>
<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<div class="table-responsive">
			<table id="empleado" class="table table-bordered">
				<thead class="">	
					<th>Descripcion</th>			
					<th>Inicio</th>
					<th>Participantes</th>
				</thead>
				<tbody><?php $acumz=$acumt=$acums=$acumc=$acum=0;?>
               @foreach ($evento as $cat) <?php $acum++; 
				?>
					<tr>
					<td>{{ $cat->descripcion}} </td>
					<td>{{ $cat->inicio}}</td>
					<td>{{ $cat->total_participantes}}</td>
				</tr>
				@endforeach
				</tbody>
				<tfoot><th > Total Eventos: <?php echo $acum;?></th><th></th><th></th>
				</tfoot>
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
	  	window.location="{{route('reportevento')}}";
	  	document.body.innerHTML=originalcontenido;
  }
</script>
@endpush