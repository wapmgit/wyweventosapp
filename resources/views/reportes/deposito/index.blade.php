@extends ('layouts.admin')
@section ('contenido')
<?php $acump=0; ?>
<div id="areaimprimir">
<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<h3>Deposito </h3>
	</div>
<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<div class="table-responsive">
			<table id="empleado" class="table table-bordered">
				<thead class="">	
					<th>Empresa</th>			
					<th>Rif</th>
					<th>Kg Pulpa</th>
					<th>Kg Cilindro</th>
					<th>Kg Secado</th>
					<th>Kg Trilla</th>
					<th>Kg Salida</th>
				</thead>
				<tbody><?php $acumz=$acumt=$acums=$acumc=$acum=0;?>
               @foreach ($empresas as $cat) <?php $acum++; 
			   $acump= $acump+$cat->kgpulpa;
			    $acumc= $acumc+$cat->kgcilindro;
			    $acums= $acums+$cat->kgsecado;
			    $acumt= $acumt+$cat->kgtrilla;
			    $acumz= $acumz+$cat->kgazul;
				?>
					<tr>
					<td>{{ $cat->nombre}} </td>
					<td>{{ $cat->rif}}</td>
					<td>{{ $cat->kgpulpa}}</td>
					<td>{{ $cat->kgcilindro}}</td>
					<td>{{ $cat->kgsecado}}</td>
					<td>{{ $cat->kgtrilla}}</td>
					<td>{{ $cat->kgazul}}</td>
				</tr>
				@endforeach
				</tbody>
				<tfoot><th colspan="2"> Total: </th><th><?php echo $acump." Kgs";?></th>
				<th><?php echo $acumc." Kgs";?></th>
				<th><?php echo $acums." Kgs";?></th>
				<th><?php echo $acumt." Kgs";?></th>
				<th><?php echo $acumz." Kgs";?></th>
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
	  	window.location="{{route('reportempleado')}}";
	  	document.body.innerHTML=originalcontenido;
  }
</script>
@endpush