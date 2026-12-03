@extends ('layouts.admin')
@section ('contenido')
  <div class="row">
      <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
        <h4>Empresa: {{$nomina->rif}} {{$nomina->nombre}} </h4>
        <label>{{$nomina->direccion}}, </label>
        <label>{{$nomina->telefono}}, {{$nomina->email}} </label></br><label>Representante: {{$nomina->representante}} </label>
        <input type="hidden" name="idnomina" class="form-control" value="{{$nomina->idnomina}}"></input>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
        <h4>Desde: <?php echo date("d-m-Y",strtotime($nomina->desde)); ?> Hasta: <?php echo date("d-m-Y",strtotime($nomina->hasta)); ?>	</h4>
        <h3>Registro: {{$nomina->documento}}</h3> 
        <h5> <?php if($nomina->condicion==2){ echo "*Anulada*"; } ?></h5> 
        <label>Observacion: {{$nomina->obs}} Salario Semanal: {{$nomina->salariobs}} Bs</label>
      </div>
      <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
        <div align="center">
        <img src="{{ asset('/img/empleados/'.$nomina->logo)}}" height="100px" width="180px" ></div>
      </div>
</div> <?php $contasig=$contd=0;  $auxdedu=$auxasig=0;?>
<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
    <div class="table-responsive">
        <table id="listanomina" class="table table-striped table-bordered table-condensed table-hover" >
          <thead><th>N°</th><th>Empleado</th><th>Cedula</th><th>Dias</th><th><?php if ($nomina->cosecha==1){ echo "Kgs";}else{ echo "Precio";}?></th><th>Subtotal Bs</th>
        @foreach($nasig as $n) <?php $contasig++; $auxasig=1; ?><th>{{$n->nombrecorto}}</th>@endforeach
        @foreach($ndedu as $d)<?php $contd++; $auxdedu=1; ?> <th>{{$d->nombrecorto}}</th>@endforeach
        <th>Total Bs</th></thead>
        <?php $contemp=0; $contdias=0;$contsubtotal=0; $contkg=0; $contdedu=$acumasig=0;$contemple=0;?>
          @foreach ($planilla as $p) <?php $contemp++; $contdias=$contdias+$p->dias; $contsubtotal=$contsubtotal+$p->subtotal;
          $contdedu=$contdedu+$p->deduccion; $acumasig=$acumasig+$p->asignacion;  $contemple=$contemple+$p->totalempleado;
          ?>
        <tr id="filaempleado"><td><?php echo $contemp; ?></td>
        <td>{{$p -> nombre}} {{$p -> apellido}}</td>
        <td>{{$p -> cedula}}</td>
        <td>{{$p -> dias}}</td>
        <td><?php if ($nomina->cosecha==1){ echo $p -> kg; $contkg=$contkg+$p -> kg;}else{ echo $p -> montodia*$nomina->tasa;}?></td>
        <td>{{$p -> subtotal*$nomina->tasa}}</td> @foreach($nasig as $n)
        <td>@foreach($asignacion as $asg) <?php if(($asg->idempleado == $p->idempleado)and($asg->idasignacion==$n->idasignacion)){ echo "+".$asg -> monto*$nomina->tasa; } ?>@endforeach
        </td>@endforeach
        @foreach($ndedu as $d) 
        <td>@foreach($deduccion as $dedu) <?php if(($dedu->idempleado == $p->idempleado)and($dedu->iddeduccion==$d->iddeduccion)){ echo "-".$dedu -> monto*$nomina->tasa; } ?>@endforeach
        </td>@endforeach
        <td><a href="{{route('recibo',['nomina'=>$nomina->idnomina,'empleado'=>$p->idempleado])}}">{{$p -> totalempleado*$nomina->tasa}}</a></td>
        </tr>
        @endforeach
        <tr><td><?php echo $contemp; ?></td><td></td><td></td><td><?php echo $contdias; ?></td><td><?php if ($nomina->cosecha==1){ echo $contkg; }?></td><td><?php echo $contsubtotal*$nomina->tasa; ?></td>
        <?php if($auxasig >0){?><td colspan="<?php echo $contasig;?>" align="center"><?php echo $acumasig*$nomina->tasa;?></td><?php } ?><?php if($auxdedu >0){?><td colspan="<?php echo "+".$contd;?>" align="center"><?php echo "-".$contdedu*$nomina->tasa;?></td><?php } ?><td><?php echo $contemple*$nomina->tasa;?></td></tr>
        </table>
      </div>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
      <table class="table table-striped table-bordered table-condensed table-hover" ><tr><td colspan="3" align="center"><strong>Resumen Asignaciones</strong></td></tr>
      <tr><td>Asignacion<td>Nombre corto</td><td>Monto</td></tr>
      @foreach ($resumenasignacion as $ra)
      <tr><td>{{$ra->nombre}}</td><td>{{$ra->nombrecorto}}</td><td>{{$ra->montoasig*$nomina->tasa}}</td></tr>
      @endforeach
      </table>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
      <table class="table table-striped table-bordered table-condensed table-hover" ><tr><td colspan="3" align="center"><strong>Resumen Deducciones</strong></td></tr>
      <tr><td>Deduccion<td>Nombre corto</td><td>Monto</td></tr>
      @foreach ($resumendeduccion as $de)
      <tr><td>{{$de->nombre}}</td><td>{{$de->nombrecorto}}</td><td>{{$de->montodedu*$nomina->tasa}}</td></tr>
      @endforeach
      </table>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
      <table class="table table-striped table-bordered table-condensed table-hover" ><tr><td colspan="3" align="center"><strong>Resumen Pagos</strong></td></tr>
      <tr><td>Nombre<td>Monto</td><td>Total Bs</td></tr>
      @foreach ($resumenpago as $pa)
      <tr><td>Bolivares</td><td><?php echo number_format( $pa->montopago*$nomina->tasa, 2,',','.').""; ?></td><td><?php echo number_format( $pa->totalpago*$nomina->tasa, 2,',','.').""; ?></td></tr>
      @endforeach
      </table>
    </div>
    <div class="col-lg-12 col-md-12 col-sm-6 col-xs-12">
					   <label>Usuario: {{$nomina->user}} </label> 
                    <div class="form-group" align="center">
                     <button type="button" id="imprimir" onclick="printdiv('areaimprimir');" class="btn btn-primary" data-dismiss="modal">Imprimir</button> 
                    </div>
    </div>
</div>
@endsection
@push ('scripts')
  <script>
  function printdiv(divname){
		document.getElementById('imprimir').style.display="none";
	 	var printcontenido =document.getElementById(divname).innerHTML;
		var originalcontenido = document.body.innerHTML;
		document.body.innerHTML =printcontenido;
	  	window.print();
	  	window.location="{{route('planillanomina')}}";
	  	document.body.innerHTML=originalcontenido;
  }
</script>
@endpush