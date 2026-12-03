@extends ('layouts.admin')
@section ('contenido')
<div class="row">     
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <h3>Nueva Nomina</h3>
            <hr> 
    </div>     
                <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">	
                 <form action="{{route('guardarnomina')}}" method="POST" enctype="multipart/form-data" > 
                  {{csrf_field()}}  
                <div class="form-group">
                        <label for="cargo">Empresa</label>
                        <select name="empresa" class="form-control" id="empresa">
                                <option value="0" selected>Seleccione...</option>
                                @foreach($empresas as $c)
                                <option value="{{$c->idempresa}}_{{$c->ultnomina}}" >{{$c->nombre}}</option>
                                @endforeach
                        </select>
                        <input type="hidden" name="idempresa" id="idempresa" class="form-control"></input>
                        <input type="hidden" name="ultnomina" id="ultnomina" class="form-control"></input>
                </div>  
                </div>          
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                        <div class="form-group">
                        <label for="sexo">Observacion</label>
                                <input name="observacion" type="text" class="form-control" ></input>
                        </div>
                </div>
				<div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                        <div class="form-group">
                        <label for="sexo">Salario Semanal Bs</label>
                                <input name="salariobs" type="number" class="form-control" ></input>
                        </div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                        <div class="form-group">
                        <label for="fecha">Desde</label>
                                <input type="date" class="form-control" id="desde" name="desde">
                        </div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                        <div class="form-group">
                        <label for="fecha">Hasta</label>
                                <input type="date" class="form-control" id="hasta" name="hasta">
                        </div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                        <div class="form-group">
                        <label for="fecha">Tasa</label>
                                <input type="number" class="form-control"  name="tasa" min="0.01"  value="0.01" step="0.01">
                        </div>
                </div>  
            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                <div class="form-group">
                   <label>
                  <input type="checkbox"  class="form-control" name="cosecha" id="cosecha" value="0"> Cosecha Café
                        </label>
                 </div>
                 </div>
                 <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12" style="display:none" id="divprecio">
                <div class="form-group">
                        <label for="fecha">Precio Kg</label>
                    <input type="number" class="form-control"  name="vkg" value="0.00" min="0.00" step="0.01">
                  </div>
                 </div>          
                
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                 <div class="form-group">
            	<button class="btn btn-primary" type="submit"><i class="fa fa-save"></i> Guardar</button>
            	<button class="btn btn-danger" type="reset"><i class="fa fa-eraser"></i> Cancelar</button>
                  </div>
          
                  </div>  
</form> 
</div>
@endsection
@push ('scripts')
<script>
  function sumaFecha(d, fecha)
{
 var Fecha = new Date();
 var sFecha = fecha || (Fecha.getDate() + "/" + (Fecha.getMonth() +1) + "/" + Fecha.getFullYear());
 var sep = sFecha.indexOf('/') != -1 ? '/' : '-';
 var aFecha = sFecha.split(sep);
 var fecha = aFecha[2]+'/'+aFecha[1]+'/'+aFecha[0];
 fecha= new Date(fecha);
 fecha.setDate(fecha.getDate()+parseInt(d));
 var anno=fecha.getFullYear();
 var mes= fecha.getMonth()+1;
 var dia= fecha.getDate();
 mes = (mes < 10) ? ("0" + mes) : mes;
 dia = (dia < 10) ? ("0" + dia) : dia;
 var fechaFinal = dia+sep+mes+sep+anno;
 return fechaFinal;
 }
 $("#cosecha").click(function() {
       if ($(this).is(":checked")){
        $("#cosecha").val(1);
        document.getElementById('divprecio').style.display="";
       } else {
        $("#cosecha").val(0);
        document.getElementById('divprecio').style.display="none";
       }
 });
$("#empresa").on("change",function(){
                var datoempresa=document.getElementById('empresa').value.split('_');
        $("#idempresa").val(datoempresa[0]);     
        $("#ultnomina").val(datoempresa[1]);
        $("#desde").val(datoempresa[1]);
                var ult=datoempresa[1];
                var varfecha=ult.split('-');
                var ano=varfecha[0]; var mes=varfecha[1]; var dia=varfecha[2];
                var fsalida = dia+"/"+mes+"/"+ano;
                var fecha1 = sumaFecha(6,fsalida);
                //paso fecha
                var aux1=fecha1.split('/'); 
                var ano1=aux1[2]; var mes1=aux1[1]; var dia1=aux1[0];
                var freves= ano1+"-"+mes1+"-"+dia1;
        $("#hasta").val(freves);
});
$("#hasta").on("change",function(){
        if($("#hasta").val() <= $("#desde").val()){ alert('Error en fechas');
        $("#hasta").val(""); }
});

</script>
@endpush