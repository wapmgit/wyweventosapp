@extends ('layouts.admin')
@section ('contenido')
<div class="row">     
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <h3>Nuevo Empleado</h3>
            <hr> 
    </div>
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">	
        <form action="{{route('guardarempleado')}}" id="formempleado" method="POST" enctype="multipart/form-data" >
          
        {{csrf_field()}}

             <div class="form-group">
            	<label for="nombre">Nombre</label>
                @if($errors->first('nombre'))<P class='text-danger'>{{$errors->first('nombre')}}</p>@endif
            	<input type="text" name="nombre" class="form-control" value="{{old('nombre')}}" onchange="conMayusculas(this)"  placeholder="Nombre...">
             </div> 
    </div>      
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">	   
            <div class="form-group">
            	<label for="Apellido">Apellido</label>
                @if($errors->first('apellido'))<P class='text-danger'>{{$errors->first('apellido')}}</p>@endif
            	<input type="text" name="apellido" class="form-control" value="{{old('apellido')}}" onchange="conMayusculas(this)" placeholder="Apellido...">
            </div>
    </div>    
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">	
            <div class="form-group">
            	<label for="descripcion">Cedula</label>
                @if($errors->first('cedula'))<P class='text-danger'>{{$errors->first('cedula')}}</p>@endif
            	<input type="number" name="cedula" id="cedula" class="form-control" value="{{old('cedula')}}" placeholder="00000000" >
            </div>
    </div>        
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
            <div class="form-group">
            	<label for="descripcion">Telefono</label>
                @if($errors->first('telefono'))<P class='text-danger'>{{$errors->first('telefono')}}</p>@endif
            	<input type="text" name="telefono" class="form-control" value="{{old('telefono')}}" placeholder="0000-0000000">
            </div>
    </div>
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
            <div class="form-group">
                 <label for="direccion">Direccion</label>
                  <input type="text" name="direccion" class="form-control" value="{{old('direccion')}}" placeholder="Direccion...">
            </div>
    </div>
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
            <div class="form-group">
                 <label for="email">Email</label>
                  <input type="text" name="email" class="form-control" value="{{old('email')}}" placeholder="Email...">
            </div>
    </div>
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
           <div class="form-group">
            <label for="sexo">Sexo</label>
                <select name="sexo" class="form-control">
                            <option value="Masculino" selected>Masculino</option>
                            <option value="Femenino">Femenino</option>
                </select>
            </div>
    </div>
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
           <div class="form-group">
            <label for="fecha">Fecha Nacimiento</label>
                    <input type="date" class="form-control"  name="fecha_nacimiento">
            </div>
    </div>
    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-6">
           <div class="form-group">
            <label for="fecha">Fecha Ingreso</label>
                    <input type="date" class="form-control"  name="fecha_ingreso">
            </div>
    </div>
	    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-6">
           <div class="form-group">
            <label for="fecha">Fecha Liquidacion</label>
                    <input type="date" class="form-control"  name="fechaliquidacion">
            </div>
    </div>
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
           <div class="form-group">
            <label for="cargo">Cargo</label>
            <select name="cargo" class="form-control">
                          @foreach($cargos as $c)
                            <option value="{{$c->idcargo}}" selected>{{$c->nombre}}</option>
                         @endforeach
                </select>
            </div>
    </div>
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                <div class="form-group">
            			<label for="imagen">Foto: </label>
            			<input type="file" name="foto" >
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
        $("#cedula").on("change",function(){ 
        var form2= $('#formempleado');
        var url2 = '{{route("validaempleado")}}';
        var data2 = form2.serialize();
        $.post(url2,data2,function(result2){  
        var resultado2=result2;
        console.log(resultado2); 
        rows=resultado2.length; 
        if (rows > 0){
        var nombre=resultado2[0].nombre;
        var cedula=resultado2[0].cedula; 
        var apellido=resultado2[0].apellido;   
        alert ('Numero de identificacion ya existe, Nombre: '+nombre+' Apellido: '+apellido+' Cedula: '+cedula);   
        $("#cedula").val("");
        }    
        });
        });
       });
function conMayusculas(field) {
            field.value = field.value.toUpperCase();
}
      </script>
@endpush