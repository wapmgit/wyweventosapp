@extends ('layouts.admin')
@section ('contenido')
<div class="row">
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
<h3>Deposito Cosecha</h3>
	</div>
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<div class="table-responsive">
			<table id="empleado" class="table table-bordered">
				<thead class="bg-primary text-white">				

					<th>Nombre</th>
					<th>Rif</th>
					<th>Desde</th>
					<th>Hasta</th>
					<th>Kg pulpa</th>
					<th>Kg Piel</th>
					<th>Kg Secado</th>
					<th>Kg Trilla</th>
					<th>Salida</th>
					<th>Opciones</th> 
				</thead>
				<tbody>
               @foreach ($deposito as $cat)
				<tr>	
					<td>{{ $cat->nombre}}
					<?php if($cat->kgtrilla > 0 ){ if($cat->idp==NULL){?> 
					@include('empresas.deposito.sociedadmodal')
					<a href="#" data-target="#sociedad-{{$cat->idregistro}}" data-toggle="modal">
					<button  class="btn btn-success btn-circle btn-sm"> <i class="fa fa-fw fa-star"></i> </button> </a><?php } } ?> 
					</td>
					<td>{{ $cat->rif}}</td>
					<td>{{ $cat->desde}}</td>
					<td>{{ $cat->hasta}}</td>
					<td>{{ $cat->kgpulpa}}</td>
					<td>{{ $cat->kgcilindro}}<?php if($cat->kgcilindro == 0 ){?>
					<a href="#" data-target="#modal-{{$cat->idregistro}}" data-toggle="modal">
					<button  class="btn btn-danger btn-circle btn-sm"> + </button> </a><?php } ?></td>
					<td>{{ $cat->kgsecado}}<?php if($cat->kgsecado == 0 ){?>
					<a href="#" data-target="#modal1-{{$cat->idregistro}}" data-toggle="modal">
					<button  class="btn btn-warning btn-circle btn-sm"> + </button> </a><?php } ?></td>
					<td>{{ $cat->kgtrilla}}<?php if($cat->kgtrilla == 0 ){?> 
					@include('empresas.deposito.modalx')
					<a href="#" data-target="#modalx-{{$cat->idregistro}}" data-toggle="modal">
					<button  class="btn btn-success btn-circle btn-sm"> + </button> </a><?php } ?> </td>
					<td>{{ $cat->kgazul}}</td>
					<td>
					<a href="{{route('verinforme',['id'=>$cat->idregistro])}}">
					<button class="btn btn-info btn-sm  btn-flat"> <i class="fas fa-info-circle"></i> Informe</button> </a>
					</td>
				</tr>
					@include('empresas.deposito.modal')
					@include('empresas.deposito.modal1')
					
				@endforeach
			</tbody>	
				<tfoot class="bg-primary text-white">
					<th>Nombre</th>
					<th>Rif</th>
					<th>Desde</th>
					<th>Hasta</th>
					<th>Kg pulpa</th>
					<th>Kg piel</th>
					<th>Kg Secado</th>
					<th>Kg Trilla</th>
					<th>Salida</th>
					<th>Opciones</th> 
			</tfoot>
			</table>
		</div>
		
	</div>
</div>
@endsection
@push ('scripts')
<script>
$(document).ready(function(){
});
  $(function () {
    $('#empleado').DataTable({
		"lengthMenu":[[10,30,50,-1],[10,30,50,"Todos"]],
    })
  })
</script>
@endpush