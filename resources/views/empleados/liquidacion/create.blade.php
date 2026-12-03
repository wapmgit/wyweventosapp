@extends ('layouts.admin')
@section ('contenido')
<div class="row">     
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <h3>Nueva Liquidacion</h3>
            <hr> 
    </div>
  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">	
        <form action="{{route('guardarliquidacion')}}" id="formempleado" method="POST" enctype="multipart/form-data" >      
        {{csrf_field()}}

             <div class="form-group">
            	<label for="nombre">Empleado</label>
                <select name="empleado" class="form-control" id="empleado">
                                <option value="0" selected>Seleccione...</option>
                                @foreach($empleados as $c)
                                <option value="{{$c->idempleado}}_{{$c->cargo}}" >{{$c->nombre}} {{$c->apellido}}</option>
                                @endforeach
                        </select>
             </div> 
    </div>      
    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">	   
            <div class="form-group">
            	<label for="Apellido">Cargo</label>
            	<input type="text" name="cargo" id="cargo" class="form-control" value="" placeholder="Cargo...">
            </div>
    </div>    
    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">	   
            <div class="form-group">
            	<label for="Apellido">Dias Laborados</label>
            	<input type="text" name="dias" id="dias" class="form-control" value=""  placeholder="Dias...">
            </div>
    </div>  
	    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">	   
            <div class="form-group">
            	<label for="Apellido">Meses</label>
            	<input type="text" name="meses" id="meses" class="form-control" value=""  placeholder="Meses...">
            </div>
		</div>  
		<div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">	   
            <div class="form-group">
            	<label for="Apellido">Desde</label>
            	<input type="text" name="desde" id="desde" class="form-control" value=""  placeholder="Desde...">
            </div>
		</div>  
		 <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">	   
            <div class="form-group">
            	<label for="Apellido">Hasta</label>
            	<input type="text" name="hasta" id="hasta" class="form-control" value=""  placeholder="Hasta...">
            </div>
		</div>  
		<div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">	   
            <div class="form-group">
            	<label for="Apellido">Acumulado</label>
            	<input type="text" name="acum" id="acum" class="form-control" value=""  placeholder="Salario...">
            </div>
		</div> 
						<div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">	   
            <div class="form-group">
            	<label for="Apellido">Asignaciones</label>
            	<input type="text" name="asig" id="asig" class="form-control" value=""  placeholder="Asignaciones...">
            </div>
		</div> 
				<div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">	   
            <div class="form-group">
            	<label for="Apellido">Deducciones</label>
            	<input type="text" name="dedu" id="dedu" class="form-control" value=""  placeholder="Deducciones...">
            </div>
		</div> 
						<div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">	   
            <div class="form-group">
            	<label for="Apellido">Monto Liquidacion</label>
            	<input type="text" name="liqui" id="liqui" class="form-control" value=""  placeholder="Monto...">
            </div>
		</div> 
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="form-group">
            	<button class="btn btn-primary" type="submit"><i class="fa fa-save"></i> Guardar</button>
            	<button class="btn btn-danger" type="reset"><i class="fa fa-eraser"></i> Cancelar</button>
            </div>
        </form>           
    </div>
</div>
@endsection
@push ('scripts')
        <script>
        $(document).ready(function(){
        $("#empleado").on("change",function(){ 
        var form2= $('#formempleado');
        var url2 = '{{route("validaliquidacion")}}';
        var data2 = form2.serialize();
        $.post(url2,data2,function(result2){  
        var resultado2=result2;

        console.log(resultado2); 
        rows=resultado2[0].length; 
        if (rows > 0){
        var dias=resultado2[0][0].dias;
        var asig=resultado2[0][0].asig;   
        var dedu=resultado2[0][0].dedu;   
        var total=resultado2[0][0].total;   
        $("#dias").val(dias);
        $("#asig").val(asig);
        $("#dedu").val(dedu);
        $("#acum").val(total);
        $("#meses").val(dias/20);
        }    
		rows2=resultado2[1].length; 
		var ultimo=(rows2-1);
		        if (rows2 > 0){
        var desde=resultado2[1][0].desde;  
        var hasta=resultado2[1][ultimo].hasta;   
        $("#desde").val(desde);
        $("#hasta").val(hasta);
        }  
        });
	var ncargo=document.getElementById('empleado').value.split('_');
	$("#cargo").val(ncargo[1]);
        });
       });
function conMayusculas(field) {
            field.value = field.value.toUpperCase();
}
      </script>
@endpush