@extends ('layouts.admin')
@section ('contenido') <form action="{{route('guardaregistro')}}" method="POST" id="formulario" enctype="multipart/form-data" >
            {{csrf_field()}}
	<div class="row">
 
	<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
		<h4>Empresa: {{$nomina->nombre}} </h4>
    <input type="hidden" name="idnomina" class="form-control" value="{{$nomina->idnomina}}"></input>
	</div>
	<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
	<h4>	Desde: <?php echo date("d-m-Y",strtotime($nomina->desde)); ?></h4> 
	</div>
	<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
		<h4>Hasta: <?php echo date("d-m-Y",strtotime($nomina->hasta)); ?></h4>
    <input type="hidden" id="vtasa" value="{{$nomina->tasa}}" name="vtasa" class="form-control"></input>
    <input type="hidden" id="montokg" value="{{$nomina->preciokg}}" name="montokg" class="form-control"></input>
	</div>
</div>
<div class="row">
        <div class="col-lg-12">
          <!-- Custom Tabs -->
          <div class="nav-tabs-custom">
            <ul class="nav nav-tabs py-2">
				<li><a href="#tab_1" data-toggle="tab"> <span class="text"><button id="litab1" class="btn btn-primary btn-icon-split px-4">Empleado </button></span></a></li>
				<li><a href="#tab_2" data-toggle="tab" > <span class="text px-2"><button id="litab2" class="btn btn-primary btn-icon-split px-4">Asignaciones</button></span></a></li>
				<li><a href="#tab_3" data-toggle="tab" > <span class="text px-2"><button id="litab3" class="btn btn-primary btn-icon-split px-4">Deducciones </button></span></a></li>
				<li><a href="#tab_5" data-toggle="tab"> <span class="text px-2"><button id="litab5" class="btn btn-primary btn-icon-split px-4">Dias </button></span></a></li>            
				<li><a href="#tab_4" data-toggle="tab"> <span class="text px-2"><button id="litab4" class="btn btn-primary btn-icon-split px-4">Pago </button></span></a></li>
             
            </ul>      
            
            <div class="tab-content">

              <div class="tab-pane active" id="tab_1">
                <b>Datos Empleado:</b>
			        	<div class="table-responsive">
		            	<table id="empleado" class="table table-bordered">
			          	<tbody>
		          		<tr>			
				        	<td> Nombre:<select name="empleado"  id="listaempleado" class="form-control" data-live-search="true" >
                  <option value="0">Seleccione..</option>      
                  @foreach($empleados as $c)
                            <option value="{{$c->idempleado}}_{{$c->cargo}}_{{$c->salario}}_{{$c->idprestamo}}_{{$c->monto}}">{{$c->empleado}} {{$c->apellido}} </option>
                         @endforeach
                  </select></td>
				        	<td>Cargo:<input type="text" class="form-control"  id="cargo" name="cargo">
                             <input type="hidden" class="form-control"  id="idempleado" name="idempleado">
                            <input type="hidden" name="nombreempleado" class="form-control" id="nombreempleado"> </input>  </td>
			        		<td>Salario:<input type="number" class="form-control" id="salario" name="salario"></td>
			        		<td>Dias: <input type="number"  class="form-control" max="7" value="1" id="dias" min="1" name="dias"></td>
			        		<td>Monto Diario: <input type="number" class="form-control"  id="montodia" name="montodia">
                  <?php if ($nomina->cosecha==1){?>
                  <td>  Kgs: <input type="number" class="form-control"  id="kg" value="0" name="kg"></td><?php } else { ?><input type="hidden" class="form-control"  id="kg" value="0" name="kg"><?php } ?>
                  <input type="hidden" class="form-control"  id="idprestamo" name="idprestamo">
                  <input type="hidden" class="form-control"  id="montoprestamo" name="montoprestamo">
                </td>
			        		<td>Subtotal: <input type="number" class="form-control" id="subtab1" name="subtab1"></td>
			          	</tr>
		            	</table>
		          	</div>
              </div>
              <!-- /.tab-pane tab1-->
              <div class="tab-pane" id="tab_2">
                <div class="row py-2">
                  <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 ">
                  <strong> Empleado:  <label id="nasig"></label></strong>
		            	<table id="tablaasignacion" class="table table-bordered">
			            	<tbody>
			            	<tr>			
				          	<td><select name="asignacion"  id="asignacion" class="form-control">
                              <option value="0">Seleccione..</option>
                             @foreach ($asignaciones as $as)
                              <option value="{{$as -> idasignacion}}_{{$as -> monto}}">{{$as -> nombre}}</option> 
                             @endforeach
                            </select></td>
				            	<td><input type="text" class="form-control"  id="montoasignacion" name="montoasignacion" placeholder="monto"></td>
				            	<td><button type="button" id="bt_asignacion" style="display:none" class="btn btn-primary btn-sm"> <span class="fa fa-fw fa-plus"></span></button></td>
			            	</tr>
		            	</table>
                  </div> 
                  <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
		            	<table id="detalleasignacion" width="100%" border="1" >
                      <thead style="background-color:#def2f3">
                          <td align="center">Opciones</td>
                          <td align="center">Asignacion</td>
                          <td align="center">Monto</td>	
                      </thead>
                      <tfoot style="background-color:#def2f3"> 
                      <td align="center">Subtotal</span></td>
                          <th></th>
                          <td align="center"><h5 id="ptotal">$.  0.00</h5><input type="hidden" name="totalasignacion" value="0" id="totalasignacion"></td>
                          </tfoot>
                      <tbody></tbody>
                  </table>
                  </div>
                </div>
			        </div>
              <!-- /.tab-pane  tab2-->
              <div class="tab-pane" id="tab_3">
                  <div class="row py-2">
                  <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 ">
                 <strong> Empleado: <label id="ndedu"></label></strong>
		                	<table id="tabladeduccion" class="table table-bordered">
			              	<tbody>
			                  	<tr>			
					            <td><select name="deduccion"  id="deduccion" class="form-control">
                              <option value="0">Seleccione..</option>
                             @foreach ($deducciones as $de)
                              <option value="{{$de -> iddeduccion}}_{{$de -> monto}}">{{$de -> nombre}}</option> 
                             @endforeach
                            </select></td>
				                	<td><input type="number" class="form-control" placeholder="monto" id="montodeduccion" value="0" name="montodeduccion"></td>
			                		<td><button type="button" id="bt_deduccion" style="display:none" class="btn btn-primary btn-sm"> <span class="fa fa-fw fa-plus"></span></button></td>
			                	</tr></tbody>
		                	</table>
                  </div>
                  <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 ">
			              <table id="detallededuccion" width="100%" border="1" >
                      <thead style="background-color:#def2f3">
                          <td align="center">Opciones</td>
                          <td align="center">Deduccion</td>
                          <td align="center">Monto</td>	
                      </thead>
                      <tfoot style="background-color:#def2f3"> 
                      <td align="center">Subtotal</td>
                          <th></th>
                          <td align="center"><h5 id="ptotald">$.  0.00</h5><input type="hidden" value="0" name="totaldeduccion" id="totaldeduccion"></td>
                          </tfoot>
                      <tbody></tbody>
                    </table>
                  </div>
		          	</div>
              </div>
              <!-- /.tab-pane tab3-->
              <div class="tab-pane" id="tab_4">
                <div class="row py-2">
                  <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                    <strong>Empleado: <label id="npago"></label></strong>
                    <h5 class="modal-title" align="center" id="ttotal">TOTAL <input type="number" id="total_empleado" value="" disabled >
                    </h5>
              
                    <table  class="table table-bordered">
                        <tbody>
                            <tr>			
                              <td><select name="mediop"  id="mediop" class="form-control">
                                <option value="0">Seleccione..</option>
                              @foreach ($medios as $me)
                                <option value="{{$me -> idmediopago}}_{{$me -> tipo}}">{{$me -> nombre}}</option> 
                              @endforeach
                              </select></td>
                            <td><input type="text" class="form-control"  id="montopago" name="montopago" placeholder="monto"></td>
                            <td><button type="button" id="bt_pago" style="display:none" class="btn btn-primary btn-sm"> <span class="fa fa-fw fa-plus"></span></button></td>
                          </tr></tbody>
                      </table>
                      </div>
                      <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                      <table id="detallepago"  width="100%" border="1">
                        <thead style="background-color:#def2f3">
                            <td align="center">Opciones</td>
                            <td align="center">Medio Pago</td>
                            <td align="center">Monto</td>
                            <td align="center">Total</td>	
                        </thead>
                        <tfoot style="background-color:#def2f3"> 
                        <td align="center">Subtotal</td>
                            <th></th>
                            <th></th>
                            <td align="center"><h5 id="ptotalp">$.  0.00</h5><input type="hidden" value="0" class="form-control" name="totalpago" id="totalpago"></td>
                            </tfoot>
                        <tbody></tbody>
                      </table></br>
                      <label class="col-lg-12 col-md-12 col-sm-12 col-xs-12" align="center"> <button class="btn btn-facebook btn-block" type="button" style="display:none"  id="btn_guardar"><i class="fa fa-save"></i> Agregar Empleado</button>
                      <img  id="labelimagen"  style="display:none" src="{{asset('img/loading8.gif')}}" width="30%" height="3px"></label>
                      </div>
                  </div>
                </div>
               <!-- del tab 4  -->
                      <!-- /.tab-pane  tab2-->
              <div class="tab-pane" id="tab_5">
                  <div class="row py-2">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
		                	<table  class="table table-bordered">
			              	<tbody>
			                  	<tr>	
								<td>Guaraña:<input type="number"  class="form-control" max="7" value="0" min="1" name="guar"></td>								
								<td>Cambur:<input type="number"  class="form-control" max="7" value="0" min="1" name="camb"></td>								
								<td>Fumigacion:<input type="number"  class="form-control" max="7" value="0" min="1" name="fumi"></td>								
								<td>Mantenimiento:<input type="number"  class="form-control" max="7" value="0" min="1" name="mant"></td>								
					             
			                	</tr></tbody>
		                	</table>
                  </div>
		          	</div>
              </div>
              </form>  
            </div>
			</div>
            <!-- /.tab-content -->
          </div>
          <!-- nav-tabs-custom -->
        </div>
</div>  <!-- row-->
<div class="row" id="lista">
  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
  <table id="listanomina" class="table table-striped table-bordered table-condensed table-hover" >
    <thead><th width="6%">N°</th><th>Empleado</th><th>Cedula</th><th width="8%">Dias</th><th width="10%">  <?php if ($nomina->cosecha==1){ echo "Kgs";}else{ echo "Precio";}?></th><th width="8%">Subtotal</th><th width="8%">Asignaciones</th><th width="8%">Deducciones</th><th width="10%">Total</th></thead>
  <?php $contemp=0; $contdias=0;$contsubtotal=0; $contasig=0; $contdedu=0;$contemple=0; $contkg=0;?>
    @foreach ($planilla as $p) <?php $contemp++; $contdias=$contdias+$p->dias; $contsubtotal=$contsubtotal+$p->subtotal;
    $contasig=$contasig+$p->asignacion; $contdedu=$contdedu+$p->deduccion; $contemple=$contemple+$p->totalempleado;
    ?>
   <tr id="filaempleado"><td><a href="#" data-target="#modaleliminar{{$p->idempleado}}" data-toggle="modal" class="btn btn-danger btn-circle btn-sm"><i class="fas fa-trash"></i></a><?php echo $contemp; ?></td>
  <td>{{$p -> nombre}} {{$p -> apellido}}</td>
  <td>{{$p -> cedula}}</td>
  <td>{{$p -> dias}}</td>
  <td> <?php if ($nomina->cosecha==1){ echo $p -> kg; $contkg=$contkg+$p -> kg;}else{ echo $p -> montodia;}?></td>
  <td>{{$p -> subtotal}}</td>
  <td>{{$p -> asignacion}}</td>
  <td>{{$p -> deduccion}}</td>
  <td>{{$p -> totalempleado}}</td>
   </tr>
     @include('nomina.planilla.modaleliminar')
  @endforeach

  <form action="{{route('guardaregistronomina')}}" method="POST" id="formulario" enctype="multipart/form-data" >
            {{csrf_field()}}
  <tfoot><tr><th><input type="text" class="form-control" readonly="true" id="pcontemp" value="<?php echo $contemp; ?>"/></th><th></th><th></th><th><input type="number" id="pdias" disabled class="form-control" value="<?php echo $contdias; ?>"></input></th><th><input type="number" class="form-control"  id="ptkg" name="ptkg" readonly="true" class="form-control" value="<?php echo $contkg; ?>"></input></th><th><input id="psubtotal" class="form-control" disabled value="<?php echo $contsubtotal;?>"></input></th><th><input id="pasig" disabled class="form-control" value="<?php echo $contasig;?>"></input></th><th><input id="pdedu" class="form-control" disabled value="<?php echo $contdedu;?>"></input></th><th><input name="ptemple" id="ptemple" class="form-control" readonly="true" value="<?php echo $contemple;?>"></input></th></tr>
  <input type="hidden" name="pidnomina" class="form-control" value="{{$nomina->idnomina}}"></input>
  <tr><td  colspan="9"> <button class="btn btn-facebook btn-block" type="submit"><i class="fas fa-check"></i> Cerra nomina</button></td></tr></tfoot>
  </form>  
</table>
  </div>
  <div class="modal fade modal-slide-in-right  " aria-hidden="true"
role="dialog" tabindex="-1" id="eliminar">
<form action="{{route('eliminarregistro')}}" method="POST" enctype="multipart/form-data" >
{{csrf_field()}}
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-primary">
			    <div class="modal-header ">
                     <h5 class="modal-title">Eliminar Registro Empleado </h5>
                <input type="hidden" name="varidnomina" class="form-control" value="{{$nomina->idnomina}}">
                <input type="hidden" name="varidempleado"  id="varidempleado" class="form-control" value="">	
				     <button type="button" class="close" data-dismiss="modal" 
			        	aria-label="Close">
                     <span aria-hidden="true">×</span>
                      </button>
                 
			    </div>
	    	</div>
			<div class="modal-body">
				<div class="row">			
				<label> Confirma eliminar el Registro ?</label>		
			    </div>  <!-- del row -->
		</div>  <!-- del modal body-->
			<div class="modal-primary">
			    <div class="modal-footer">
                    <div class="form-group">
                    <button type="button" class="btn btn-default btn-outline pull-left" data-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary btn-outline pull-right">Confirmar</button>
                    </div>
		    	</div>
			</div>
	</div>
			
    </form>   
</div>
</div>
@endsection
@push ('scripts')
<script>
  $("#litab2").on("click",function(){ 
    $("#litab2").attr("style","background-color: #000000"); 
    $("#litab1").attr("style","background-color: "); 
    $("#litab3").attr("style","background-color: "); 
    $("#litab4").attr("style","background-color: "); 
	    $("#litab5").attr("style","background-color: "); 
  });
  $("#litab1").on("click",function(){ 
    $("#litab1").attr("style","background-color: #000000"); 
    $("#litab2").attr("style","background-color: "); 
    $("#litab3").attr("style","background-color: "); 
    $("#litab4").attr("style","background-color: "); 
	    $("#litab5").attr("style","background-color: "); 
  });
  $("#litab3").on("click",function(){ 
    $("#litab3").attr("style","background-color: #000000"); 
    $("#litab1").attr("style","background-color: "); 
    $("#litab2").attr("style","background-color: "); 
    $("#litab4").attr("style","background-color: "); 
	    $("#litab5").attr("style","background-color: "); 
  });
  $("#litab4").on("click",function(){ 
    $("#litab4").attr("style","background-color: #000000"); 
    $("#litab1").attr("style","background-color: "); 
    $("#litab2").attr("style","background-color: "); 
    $("#litab3").attr("style","background-color: "); 
    $("#litab5").attr("style","background-color: "); 
  });
    $("#litab5").on("click",function(){ 
    $("#litab5").attr("style","background-color: #000000"); 
    $("#litab4").attr("style","background-color: "); 
    $("#litab1").attr("style","background-color: "); 
    $("#litab2").attr("style","background-color: "); 
    $("#litab3").attr("style","background-color: "); 
  });
  $("#btn_guardar").on("click",function(){
      $("#labelimagen").fadeIn("fast");
      $("#pcontemp").val(parseFloat($("#pcontemp").val())+1);   var aux1= $("#pcontemp").val();
      $("#btn_guardar").fadeOut("fast");
        var form1= $('#formulario');
        var url1 = form1.attr('action');
        var data1 = form1.serialize();
      $.post(url1,data1,function(result){  
      var resultado=result;
      console.log(resultado); 
      var id=resultado.idempleado; 
      var nombre=resultado.nombre; 
      var apellido=resultado.apellido;
      var cedula=resultado.cedula;  
      var asignacion=resultado.asignacion;
      var dias=resultado.dias;
      var kg=resultado.kg;
      var precio=resultado.montodia;
      var subtotal=resultado.subtotal;
      var deduccion=resultado.deduccion;
      var totalempleado=resultado.totalempleado;  
      if(kg>0){var auxdato=kg; 
        $("#ptkg").val(financial(parseFloat($("#ptkg").val())+parseFloat(kg)));
      }else { var auxdato=precio; }
      var fila='<tr class="selected"><td><a href="#" onclick="eliminareg('+id+');" data-target="#eliminar" data-toggle="modal"  class="btn btn-danger btn-circle btn-sm"><i class="fas fa-trash"></i></a>'+aux1+'</td><td>'+nombre+' '+apellido+'</td><td>'+cedula+'</td><td>'+dias+'</td><td>'+auxdato+'</td><td>'+subtotal+'</td><td>'+asignacion+'</td><td>'+deduccion+'</td><td>'+totalempleado+'</td></tr>';
              $('#listanomina').append(fila);  
          alert('Empleado Registrado con exito');
          for (var m=0;m<10;m++){
          $("#filaasig" + m).remove();
          $("#filadedu" + m).remove();
          $("#fila" + m).remove();
            }
            $("#ptotal").html("$  : 0.00");
            $("#ptotald").html("$  : 0.00"); 
            $("#ptotalp").html("$  : 0.00"); 
            $("#pdias").val(parseFloat($("#pdias").val())+dias);
            $("#psubtotal").val(financial(parseFloat($("#psubtotal").val())+parseFloat(subtotal)));
            $("#pasig").val(financial(parseFloat($("#pasig").val())+parseFloat(asignacion)));
            $("#pdedu").val(financial(parseFloat($("#pdedu").val())+parseFloat(deduccion)));
            $("#ptemple").val(financial(parseFloat($("#ptemple").val())+parseFloat(totalempleado)));

            $("#nasig").text("");
            $("#ndedu").text("");
	          $("#npago").text("");
            $("#totalasignacion").val('0'); $("#totaldeduccion").val('0');$("#totalpago").val('0');    cont=0;total=0;psubtotal=[];contd=0;totald=0;psubtotald=[];
            contp=0;totalp=0;psubtotalp=[];
            document.getElementById('bt_asignacion').style.display="none";  
            document.getElementById('bt_deduccion').style.display="none"; 
            document.getElementById('bt_pago').style.display="none";
            document.getElementById('btn_guardar').style.display="none";
            $('#listaempleado :selected').remove(); 
            $("#formulario")[0].reset();
            $("#labelimagen").fadeOut("fast");
            $("#litab1").attr("style","background-color: #000000"); 
            $("#litab4").attr("style","background-color: "); 
          //  $("#tab_1").attr("class","tab-pane active");
    });
  });  
  function eliminareg(index){
    $("#varidempleado").val(index);
    }

  $("#ttotal").on("click",function(){
if($("#total_empleado").val()!= ""){
  $("#montopago").val($("#total_empleado").val());
  }
}  );
	function financial(x) {
  return Number.parseFloat
(x).toFixed(2);
}
	$('#listaempleado').on("change",function(){

		datosempleados=document.getElementById('listaempleado').value.split('_');
    $("#idempleado").val(datosempleados[0]);  
    $("#cargo").val(datosempleados[1]);
	  $("#salario").val(datosempleados[2]);
    $("#idprestamo").val(datosempleados[3]);
    $("#montoprestamo").val(datosempleados[4]); var montoprestamo=datosempleados[4];
    $("#ndedu").text($("#listaempleado option:selected").text()+"->" + montoprestamo); 
    $("#nombreempleado").val($("#listaempleado option:selected").text());
    $("#nasig").text($("#listaempleado option:selected").text());
	  $("#npago").text($("#listaempleado option:selected").text());
    $("#montodia").val(financial($("#salario").val()/28));
	});
	$("#dias").on("change",function(){
		var salario=$("#montodia").val();
		$("#subtab1").val(financial(salario*$("#dias").val()));
    $("#total_empleado").val(financial(salario*$("#dias").val()));
	});
  $("#kg").on("change",function(){
		var mkgs=$("#montokg").val();
		$("#subtab1").val(financial(mkgs*$("#kg").val()));
    $("#total_empleado").val(financial(mkgs*$("#kg").val()));
	});
	  $("#salario").on("change",function(){
	$("#montodia").val(financial($("#salario").val()/28));
	});
	$("#montodia").on("change",function(){
	$("#subtab1").val(financial($("#montodia").val()*$("#dias").val()));
    $("#total_empleado").val(financial($("#montodia").val()*$("#dias").val()));
	$("#salario").val(financial($("#montodia").val()*30));
	});
	$('#asignacion').on("change",function(){ 		
		datosasignacion=document.getElementById('asignacion').value.split('_');
      $("#montoasignacion").val(datosasignacion[1]);
      document.getElementById('bt_asignacion').style.display="";    
	});
  $('#deduccion').on("change",function(){ 		
		datosdeduccion=document.getElementById('deduccion').value.split('_');
      $("#montodeduccion").val(datosdeduccion[1]);
      document.getElementById('bt_deduccion').style.display="";
	});
  $('#mediop').on("change",function(){ 		
		datospago=document.getElementById('mediop').value.split('_');
      tipo=datospago[1];
      var auxp=(parseFloat($("#subtab1").val())+parseFloat($("#totalasignacion").val()))-(parseFloat($("#totaldeduccion").val())+parseFloat($("#totalpago").val()));
      tasa=$("#vtasa").val();
      document.getElementById('bt_pago').style.display="";
      if (tipo == 2){  $("#total_empleado").val(financial(auxp*tasa));}
      if (tipo == 1){  $("#total_empleado").val(financial(auxp));}
     
	});
	$('#bt_asignacion').click(function(){
     agregarasignacion();
    });
	cont=0;
    total=0;
    psubtotal=[];
    function agregarasignacion(){
     sumasig=  $("#total_empleado").val();  if (sumasig>0){
        datoasig=document.getElementById('asignacion').value.split('_');
        idasig=datoasig[0];
		nombreasig=$("#asignacion option:selected").text();
		montoasig=$("#montoasignacion").val();
        if (idasig!="" && montoasig != ""){ 
			psubtotal[cont]=montoasig;
                total=parseFloat(total)+parseFloat(psubtotal[cont]); 
          var fila='<tr class="selected" id="filaasig'+cont+'"><td align="center"><a href="#" onclick="eliminarasig('+cont+');"class="btn btn-danger btn-circle btn-sm"><i class="fas fa-trash"></i></a></td><td><input type="hidden" name="pasignacion[]" value="'+idasig+'">'+nombreasig+'</td><td><input type="hidden" name="pmontoasignacion[]" readonly="true" value="'+montoasig+'">'+montoasig+'</td></tr>';
              cont++;   
              $("#asignacion").val('0');
              $("#ptotal").html("$  : " + financial(total)); 
              $("#totalasignacion").val(financial(total));
              $('#detalleasignacion').append(fila);
              $("#total_empleado").val(parseFloat(sumasig)+parseFloat(montoasig));
              $("#montoasignacion").val(0);
              document.getElementById('btn_asignacion').style.display="";
		}else
              {
              alert("Verifique informacion!")
              }
            }
    }  
    function eliminarasig(index){
        total=parseFloat(total)-parseFloat(psubtotal[index]);
        $("#ptotal").html("$ : " + financial(total));
        $("#totalasignacion").val(financial(total));
        var te=$("#total_empleado").val();
        $("#total_empleado").val(parseFloat(te)-parseFloat(psubtotal[index]));
        $("#filaasig" + index).remove();
    }
    $('#bt_deduccion').click(function(){
     agregardeduccion();
    });
    contd=0;
    totald=0;
    psubtotald=[];
    function agregardeduccion(){
        restadedu= parseFloat($("#total_empleado").val()); 
      	montodedu=parseFloat($("#montodeduccion").val());    if (montodedu < restadedu){
        datodedu=document.getElementById('deduccion').value.split('_');
        iddedu=datodedu[0];
		nombrededu=$("#deduccion option:selected").text();
        if (iddedu!="" && montodedu != ""){ 
		      	psubtotald[cont]=montodedu;
                totald=parseFloat(totald)+parseFloat(psubtotald[cont]); 
          var fila='<tr class="selected" id="filadedu'+contd+'"><td align="center"><a href="#" onclick="eliminardedu('+contd+');"class="btn btn-danger btn-circle btn-sm"><i class="fas fa-trash"></i></a></td><td><input type="hidden" name="pdeduccion[]" value="'+iddedu+'">'+nombrededu+'</td><td><input type="hidden" name="pmontodeduccion[]" readonly="true" value="'+montodedu+'">'+montodedu+'</td></tr>';
              contd++;   
              $("#deduccion").val('0');
              $("#montodeduccion").val(0);
              $("#ptotald").html("$  : " + financial(totald)); 
              $("#totaldeduccion").val(financial(totald));
              $('#detallededuccion').append(fila);
              $("#total_empleado").val(financial(parseFloat(restadedu)-parseFloat(montodedu)));
              document.getElementById('btn_deduccion').style.display="";
		}else
              {
              alert("Verifique informacion!");
              }
            } else {
              alert("Monto de Deduccion no puede ser mayor al salario del empleado.");
              $("#montodeduccion").val(0);
              }
    }  
    function eliminardedu(index){
        totald=parseFloat(totald)-parseFloat(psubtotald[index]);
        alert(totald);
        $("#ptotald").html("$ : " + financial(totald));
        $("#totaldeduccion").val(financial(totald));
        var te=$("#total_empleado").val();
        $("#total_empleado").val(parseFloat(te)+parseFloat(psubtotald[index]));
        $("#filadedu" + index).remove();
    }
    $('#bt_pago').click(function(){
     agregarpago();
    });
    contp=0;
    totalp=0;
    psubtotalp=[];
    function agregarpago(){
        totalpago= $("#total_empleado").val();
         montopago=$("#montopago").val();
        if ((totalpago>0)&&(montopago<=totalpago)) {
   
        datopago=document.getElementById('mediop').value.split('_');
        idpago=datopago[0];
        tipo=datopago[1];
        if(tipo == 2){ 
          tasa=$("#vtasa").val();
          montoreal=financial(montopago/tasa); totalpago=financial(totalpago/tasa);}else{montoreal=montopago;}
		      nombrepago=$("#mediop option:selected").text();
        if (idpago!="" && montopago != ""){ 
		          	psubtotalp[contp]=montoreal;
                totalp=parseFloat(totalp)+parseFloat(psubtotalp[contp]); 
          var fila='<tr class="selected" id="fila'+contp+'"><td align="center"><a href="#" onclick="eliminarpago('+contp+');"class="btn btn-danger btn-circle btn-sm"><i class="fas fa-trash"></i></a></td><td><input type="hidden" name="ppago[]" value="'+idpago+'">'+nombrepago+'</td><td><input type="hidden" name="pmontopago[]" readonly="true" value="'+montopago+'">'+montopago+'</td><td><input type="hidden" name="ptotal[]" readonly="true" value="'+montoreal+'">'+montoreal+'</td></tr>';
              contp++;   
              $("#montopago").val(0);
              $("#mediop").val('0');
              $("#totalpago").val(financial(totalp));
              $("#ptotalp").html("$  : " + financial(totalp)); 
              $('#detallepago').append(fila);
              $("#total_empleado").val(parseFloat(totalpago)-parseFloat(montoreal));
              document.getElementById('btn_guardar').style.display="";
		}else
              {
              alert("Verifique informacion!")
              }
            }else{
              alert("Verifique Monto!")
              }
    } 
    function eliminarpago(index){
      var auxt=$("#total_empleado").val();
        totalp=parseFloat(totalp)-parseFloat(psubtotalp[index]);
        alert(totalp);
        $("#ptotalp").html("$ : " + financial(totalp));
        $("#totalpago").val(financial(totalp));
        $("#total_empleado").val(parseFloat(auxt)+parseFloat(psubtotalp[index]));
        $("#fila" + index).remove();
    }
    
</script>
@endpush