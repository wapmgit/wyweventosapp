@extends ('layouts.admin')
@section ('contenido')
	<div class="row">
	<div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
		<h3>Eventos
		<a href="{{route('eventos/create')}}" class="btn btn-primary btn-icon-split">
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
					<th>Descripcion</th>
					<th>Inicio</th>
					<th>Estatus</th>
					<th>Opciones</th> 
				</thead>
				<tbody>
               @foreach ($data as $cat)
				<tr>
				
					<td>{{ $cat->descripcion}}</td>
					<td>{{ $cat->inicio}}</td>
					<td><?php  if ($cat->estatus==0){ echo "Aperturado";}
					else{ echo "Finalizado"; }
					?></td>
					<td>
						<a href="{{route('editevento',['id'=>$cat->idevento])}}">
					<button class="btn btn-success btn-sm edit btn-flat"><i class="fa fa-edit"></i> Editar</button> </a>
					</td>
				</tr>
				
				@endforeach
			</tbody>
				<tfoot class="bg-primary text-white">
					<th>Descripcion</th>
					<th>Inicio</th>
					<th>Estatus</th>
				 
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