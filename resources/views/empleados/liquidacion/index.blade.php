@extends ('layouts.admin')
@section ('contenido')

<div class="row">
	<div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
		<h3>Liquidaciones
		<a href="{{route('liquidacion/create')}}" class="btn btn-primary btn-icon-split">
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
					<th>Dias</th>
					<th>Meses</th>
					<th>Hesde</th>
					<th>Hasta</th>
					<th>Fecha Liquidacion</th>
					<th>Monto</th>
					<th>Opciones</th> 
				</thead>
				<tbody>
               @foreach ($empleados as $cat)
				<tr>
				
					<td>{{ $cat->nombre}} {{ $cat->apellido}}</td>
					<td >{{ $cat->dias}} </td>
					<td>{{ $cat->meses}}</td>
					<td><?php echo date_format(date_create($cat->desde),'d-m-Y'); ?></td>
					<td><?php echo date_format(date_create($cat->hasta),'d-m-Y'); ?></td>
					<td><?php echo date_format(date_create($cat->fecha),'d-m-Y'); ?></td>
					<td>{{ $cat->montoliquidacion}} $</td>
					<td>
					<a href="{{route('fichaliquidacion',['id'=>$cat->idliquidacion])}}">
					<button class="btn btn-info btn-sm  btn-flat"><i class="fas fa-info"></i> Recibo</button> </a>		
					</td>
				</tr>
				@include('empleados.empleado.prestamomodal')
				@endforeach
			</tbody>
				<tfoot class="bg-primary text-white">
					<th>Nombre</th>
					<th>Dias</th>
					<th>Meses</th>
					<th>Hesde</th>
					<th>Hasta</th>
					<th>Fecha Liquidacion</th>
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