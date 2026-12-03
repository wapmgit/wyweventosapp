@extends ('layouts.admin')
@section ('contenido')
	<div class="row">
	<div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
		<h3>Distribucion de Cosecha
	</div>
</div>
<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<div class="table-responsive">
			<table id="empleado" class="table table-bordered">
				<thead class="bg-primary text-white">				
					<th>Socio</th>
					<th>Ficna</th>
					<th>Nomina</th> 
					<th>Fecha</th> 
					<th>Kg</th> 
					<th>%</th> 
					<th>Kg Socio</th> 
					<th>Pend.</th> 
					<th>Opc.</th> 
				</thead>
				<tbody>
               @foreach ($distribucion as $cat)
				<tr>	
					<td>{{ $cat->socio}}</td>
					<td>{{ $cat->nombre}}</td>
					<td>{{ $cat->idnomina}}</td>
					<td><?php echo date("d-m-Y",strtotime($cat->desde))." - ".date("d-m-Y",strtotime($cat->hasta)); ?></td>
						<td>{{ $cat->kg}}</td>
						<td>{{ $cat->porcentaje}}</td>
						<td>{{ $cat->kgsocio}}</td>
						<td>{{ $cat->pendiente}}</td>
					<td> <?php if($cat->pendiente>0){ ?>	<a href="#" data-target="#modal-{{$cat->idp}}" data-toggle="modal">
					<button  class="btn btn-primary btn-circle btn-sm"><i class="fa fa-fw fa-angle-right"></i></button> </a><?php } ?>
<?php if($cat->kgsocio>$cat->pendiente){ ?>				
				<a href="{{route('verinforme',['id'=>$cat->idregistro])}}">
					<button class="btn btn-info btn-circle  btn-sm"> <i class="fas fa-info-circle"></i> </button> </a><?php } ?>
					</td>
				</tr>
					@include('empresas.distribucion.modal')
				@endforeach
			</tbody>
				<tfoot class="bg-primary text-white">
					<th>Socio</th>
					<th>Ficna</th>
					<th>Nomina</th> 
					<th>Fecha</th> 
					<th>Kg</th> 
					<th>%</th> 
					<th>Kg Socio</th>
					<th>Pend.</th>
					<th>Opc.</th> 
			</tfoot>
			</table>
		</div>
		
	</div>
@endsection
@push ('scripts')
<script>
  $(function () {
    $('#empleado').DataTable({
		"lengthMenu":[[10,30,50,-1],[10,30,50,"Todos"]],
    })
  })
</script>
@endpush