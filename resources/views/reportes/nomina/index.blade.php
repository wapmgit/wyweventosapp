@extends ('layouts.admin')
@section ('contenido')

<div class="row" id="cabecera">
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" >
				<div class="box">
						<div class="box-header with-border">
							<h3 class="box-title">Sistema de Nomina</h3>
							<div align="right">
								<button class="btn btn-box-tool" data-widget="remove" id="bcerrar"><i class="fa fa-times"></i></button>
							</div>
						</div>
						<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
							<h3>Indique la fecha para la consulta</h3>
						</div>
				</div>	
	</div>
	@include('reportes.nomina.search')
	
</div>
<hr id="linea">
<div class="row">
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<h3 align="center">REPORTE RESUMEN DE NOMINAS</h3> <p align="right">
		<?php  echo $fecha=date_format(date_create($searchText),'d-m-Y');?> al
		<?php  echo $fecha2=date_format(date_create($searchText2),'d-m-Y');?></p>
		<table class="table table-striped table-bordered table-condensed table-hover">
			<thead >
		
			<th>Empresa</th>
			<th>Documento</th>
			<th>Empleados</th>
			<th>Dias</th>
			<th>Kgs</th>
			<th>Asignaciones</th>
			<th>Deducciones</th>
			<th>Monto</th>
			<th>Desde</th>
			<th>Hasta</th>
			<th>Observacion</th>
			</thead>
			<?php $tdias= 0; $tasg=0; $tdedu=0; $temp=0; $tmont=0; $tkg=0;?>
				@foreach ($nomina as $q)    
				<?php $tdias=$tdias+$q->tdias; $tasg=$tasg+$q->tasg; $tkg=$tkg+$q->tkg;  $temp=$temp+$q->templeados; $tdedu=$tdedu+$q->tdedu; ?>       
			<tr>
			<td>{{$q->nombre}}</td>
			<td>{{$q->documento}}</td>
			<td> {{$q->templeados}}</td>
			<td> {{$q->tdias}}</td>
			<td> {{$q->tkg}}</td>
			<td>{{$q->tasg}}</td>
			<td>{{$q->tdedu}}</td>
			<td><?php $tmont=$tmont+$q->monto; echo number_format($q->monto, 2,',','.'); ?></td>
			<td><?php  echo date_format(date_create($q->desde),'d-m-Y');?></td>
			<td><?php  echo date_format(date_create($q->hasta),'d-m-Y');?></td>
			<td> {{$q->obs}}</td>
			</tr>
			@endforeach
			<tr>
			<td colspan="2"></td>
			<td><?php echo $temp; ?></td>
			<td><?php echo $tdias; ?></td>
			<td><?php echo $tkg; ?></td>
			<td><?php echo $tasg; ?></td>
			<td><?php echo $tdedu; ?></td>
			<td><?php  echo number_format($tmont, 2,',','.'); ?></td>
			<td colspan="3"></td>
			</tr>
		</table>
	</div>
	        <div class="col-lg-12 col-md-12 csol-sm-6 col-xs-12">
            <div class="form-group" align="center">
                <button type="button" id="imprimir" class="btn btn-primary" data-dismiss="modal">Imprimir</button>
                            <!---  <a href="/reportes/excel/inventariofisico"><button class="btn btn-warning">TXT</button></a> --->
            </div>
        </div>
</div>
@endsection
@push ('scripts')
<script>
	$('#imprimir').click(function(){
		document.getElementById('imprimir').style.display="none";
		window.print(); 
		window.location="{{route('reportenomina')}}";
    });
    $('#bcerrar').on('click',function(){
		document.getElementById('cabecera').style.display="none"; 
		document.getElementById('linea').style.display="none"; 
    })
</script>
@endpush