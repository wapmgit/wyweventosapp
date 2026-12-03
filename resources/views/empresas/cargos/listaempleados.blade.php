@extends ('layouts.admin')
@section ('contenido')
<?php $acump=0; ?>
<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<h3>Lista de Empleados </h3>
	</div>
<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<div class="table-responsive">
			<table id="empleado" class="table table-bordered">
				<thead class="">	
					<th>Empleado</th>			
					<th>Cedula</th>
					<th>Telefono</th>
                    <th>Fecha de Nacimiento</th>
					<th>Edad </th>
					<th>sexo</th>
					<th>Cargo</th>
                    <th>Salario</th>
					<th>Fecha Ingreso</th> 
				</thead>
				<tbody><?php $acum=0;  $edad_diff=0; ?>
               @foreach ($empleados as $cat) <?php $acum++;
               		   $fnacimiento= $cat->fnacimiento;
                          $diasactual=date("Y-m-d");
                          $edad_diff =date_diff(date_create($fnacimiento),date_create($diasactual));
               ?>
				<tr>
					<td>{{ $cat->nombre}} {{ $cat->apellido}}</td>
					<td>{{ $cat->cedula}}</td>
					<td>{{ $cat->telefono}}</td>
					<td><?php echo date("d-m-Y",strtotime($cat->fnacimiento)); ?></td>
					<td><?php echo $edad_diff->format('%y'); ?></td>
					<td>{{$cat->sexo}}</td>
					<td>{{ $cat->cargo}}</td>
                    <td>{{ $cat->salario}}</td>
					<td><?php echo date("d-m-Y",strtotime($cat->fechaingreso)); ?></td>
				</tr>
				@endforeach
			</tbody>
			<tfoot><th colspan="4"> Total: </th><th><?php echo $acum." empleados";?></th><th colspan="4"></th></tfoot>
			</table>
		</div>
		
	</div>
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
    <button type="button" id="imprimir" class="btn btn-primary" data-dismiss="modal">Imprimir</button> 
	</div>
@endsection
@push ('scripts')
<script>
  $(document).ready(function(){
    $('#imprimir').click(function(){
      document.getElementById('imprimir').style.display="none";
      window.print(); 
      window.location="{{route('cargos')}}";
    });
  });
</script>
@endpush