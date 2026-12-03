@extends ('layouts.admin')
@section ('contenido')
	<div class="row">
	<div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
		<h3>listado de Nominas </h3>
	</div>
</div>
<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<div class="table-responsive">
			<table id="empleado" class="table table-bordered">
				<thead class="bg-primary text-white">				
					<th>#Documento</th>
					<th>Empresa</th>
					<th>Desde </th>
					<th>Hasta</th>
					<th>Observacion</th>
					<th>Kgs.</th>
					<th>Tasa</th>
					<th>Monto</th>
					<th>Opciones</th> 
				</thead>
				<tbody>
               @foreach ($nomina as $cat)
				<tr>
				
					<td>{{ $cat->documento}}</td>
					<td>{{ $cat->nombre}}</td>
					<td> <?php  echo $fecha=date_format(date_create($cat->desde),'d-m-Y');?></td>
					<td><?php  echo $fecha=date_format(date_create($cat->hasta),'d-m-Y');?></td>
					<td>{{ $cat->obs}}</td>
					<td>{{ $cat->tkg}}</td>
					<td>{{ $cat->tasa}} Bs.</td>
					<td>{{ $cat->monto}} $</td>
					<td>
						<a href="{{route('verplanilla',['id'=>$cat->idnomina])}}">
					<button class="btn btn-info btn-sm  btn-flat"> <i class="fas fa-info-circle"></i> Ver</button> </a>
						<a href="{{route('planillabs',['id'=>$cat->idnomina])}}">
					<button class="btn btn-info btn-sm info btn-flat"><i class="fa fa-info"></i> Ver Bs</button> </a>
					</td>
				</tr>
				@endforeach
			</tbody>
				<tfoot class="bg-primary text-white">
					<th>Documento</th>	
					<th>Empresa</th>
					<th>Desde </th>
					<th>Hasta</th>
					<th>Monto</th>
					<th>Kgs.</th>
					<th>Tasa</th>
					<th>Monto</th>
					<th>Opciones</th>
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