@extends ('layouts.admin')
@section ('contenido')

<div class="row">
	<div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
		<h3>Participantes
		<a href="{{route('participante/create')}}" class="btn btn-primary btn-icon-split">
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
					<th>Cedula</th>
					<th>Nacimiento</th>
					<th>Telefono</th>
					<th>Direccion</th>
					<th>Opciones</th> 
				</thead>
				<tbody>
               @foreach ($data as $cat)
				<tr>
				
					<td>{{ $cat->nombres}}</td>			
					<td>{{ $cat->cedula}}</td>
					<td>{{ $cat->f_nacimiento}}</td>
					<td>{{ $cat->telefono}}</td>
					<td>{{ $cat->direccion}}</td>
					<td>
						<a href="{{route('editarparticipante',['id'=>$cat->idparticipante])}}">
					<button class="btn btn-success btn-sm edit btn-flat"><i class="fa fa-edit"></i> Editar</button> </a>
				<!--	<a href="#" data-target="#prestamomodal-{{$cat->idempleado}}" data-toggle="modal">
					<button class="btn btn-dark btn-sm  btn-flat"><i class="fas fa-dollar-sign"></i> Prest.</button> </a>
					<a href="{{route('fichaempleado',['id'=>$cat->idempleado])}}">
					<button class="btn btn-info btn-sm  btn-flat"><i class="fas fa-info"></i> ficha</button> </a>	 -->	
					</td>
				</tr>
				@endforeach
			</tbody>
				<tfoot class="bg-primary text-white">
		<th>Nombre</th>
					<th>Cedula</th>
					<th>Edad</th>
					<th>Telefono</th>
					<th>Direccion</th>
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