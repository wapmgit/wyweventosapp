@extends ('layouts.admin')
@section ('contenido')
	<div class="row">
	<div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
		<h3>Empresas
		<a href="{{route('empresa/create')}}" class="btn btn-primary btn-icon-split">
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
					<th>Nombre</th>
					<th>Rif</th>
					<th>Email</th>
					<th>Telefono</th>
					<th>Direccion</th>
					<th>Logo</th>
					<th>Opciones</th> 
				</thead>
				<tbody>
               @foreach ($empresa as $cat)
				<tr>
				
					<td>{{ $cat->nombre}}</td>
					<td>{{ $cat->rif}}</td>
					<td>{{ $cat->email}}</td>
					<td>{{ $cat->telefono}}</td>
					<td>{{ $cat->direccion}}</td>
					<td align="center"><img src="{{ asset('/img/empleados/'.$cat->logo)}}" height="50px" width="50px" ></td>
					<td>
						<a href="{{route('editarempresa',['id'=>$cat->idempresa])}}">
					<button class="btn btn-success btn-sm edit btn-flat"><i class="fa fa-edit"></i> Editar</button> </a>
					</td>
				</tr>
				
				@endforeach
			</tbody>
				<tfoot class="bg-primary text-white">
					<th>Nombre</th>
					<th>Rif</th>
					<th>Email</th>
					<th>Telefono</th>
					<th>Direccion</th>
					<th>Logo</th>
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