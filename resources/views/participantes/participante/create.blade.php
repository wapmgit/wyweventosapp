@extends ('layouts.admin')
@section ('contenido')
<div class="row">     
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <h3>Nuevo Participante</h3>
            <hr> 
    </div>
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">	
        <form action="{{route('guardarparticipante')}}" id="formempleado" method="POST" enctype="multipart/form-data" >
          
        {{csrf_field()}}

             <div class="form-group">
            	<label for="nombre">Nombres</label>
                @if($errors->first('nombre'))<P class='text-danger'>{{$errors->first('nombres')}}</p>@endif
            	<input type="text" name="nombres" class="form-control" required value="{{old('nombres')}}" onchange="conMayusculas(this)"  placeholder="Nombres y Apellidos...">
             </div> 
    </div>        
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">	
            <div class="form-group">
            	<label for="descripcion">Cedula</label>
                @if($errors->first('cedula'))<P class='text-danger'>{{$errors->first('cedula')}}</p>@endif
            	<input type="number" name="cedula" id="cedula" required class="form-control" value="{{old('cedula')}}" placeholder="00000000" >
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
                    <input type="date" class="form-control" required name="fecha_nacimiento">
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