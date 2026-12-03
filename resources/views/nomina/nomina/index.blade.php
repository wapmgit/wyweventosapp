@extends ('layouts.admin')
@section ('contenido')
	<div class="row">
	<div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
		<h3>Nominas 
		<a href="{{route('crearnomina')}}" class="btn btn-primary btn-icon-split">
                                        <span class="icon text-white-50">
                                            <i class="fas fa-plus"></i>
                                        </span>
                                        <span class="text"><button class="btn btn-primary btn-icon-split">Nuevo </button></span>
                                    </a></h3>
	</div>
</div>
<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<div class="table-responsive">
			<table id="empleado" class="table table-bordered">
				<thead class="bg-primary text-white">	
					<th>Documento</th>			
					<th>Empresa</th>
					<th>Desde </th>
					<th>Hasta</th>
					<th>Observacion</th>
					<th>Cosecha</th>
					<th>Tasa</th>
					<th>Opciones</th> 
				</thead>
				<tbody>
               @foreach ($nomina as $cat)
				<tr>
					<td>{{ $cat->documento}}</td>
					<td>{{ $cat->nombre}}</td>
					<td><?php echo date("d-m-Y",strtotime($cat->desde)); ?></td>
					<td><?php echo date("d-m-Y",strtotime($cat->hasta)); ?></td>
					<td>{{ $cat->obs}}</td>
					<td>@if ($cat->cosecha== 1) Precio Kg.:  {{ $cat->preciokg }}@endif</td>
					<td>{{ $cat->tasa}}</td>
					<td>
						<a href="{{route('planilla',['id'=>$cat->idnomina])}}">
					<button class="btn btn-success btn-sm edit btn-flat"><i class="fa fa-edit"></i>Cargar</button> </a>
					<a href="{{route('planillabs',['id'=>$cat->idnomina])}}">
					<button class="btn btn-info btn-sm info btn-flat"><i class="fa fa-info"></i> Ver Bs</button> </a>
					<a href="#" data-target="#modalanular{{$cat->idnomina}}" data-toggle="modal">
					<button class="btn btn-danger btn-sm  btn-flat">Anular</button></a>
					</td>
				</tr>
				@include('nomina.nomina.modalanular')
				@endforeach
			</tbody>
				<tfoot class="bg-primary text-white">
					<th>Documento</th>
					<th>Empresa</th>
					<th>Desde </th>
					<th>Hasta</th>
					<th>Observacion</th>
					<th>Cosecha</th>
					<th>Tasa</th>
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