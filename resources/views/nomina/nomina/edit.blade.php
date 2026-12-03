@extends ('layouts.admin')
@section ('contenido')
<div class="row">     
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <h3>Editar Empleado</h3>
            <hr> 
    </div>
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">	
        <form action="{{route('actualizaempleado')}}" method="POST" enctype="multipart/form-data" >
          
        {{csrf_field()}}

             <div class="form-group">
            	<label for="nombre">Nombre</label>
                <input type="hidden" name="id" class="form-control" value="{{$empleado->idempleado}}">
            	<input type="text" name="nombre" class="form-control" value="{{$empleado->nombre}}"  placeholder="Nombre...">
             </div> 
    </div>      
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">	   
            <div class="form-group">
            	<label for="Apellido">Apellido</label>
 
            	<input type="text" name="apellido" class="form-control" value="{{$empleado->apellido}}" onchange="conMayusculas(this)" placeholder="Apellido...">
            </div>
    </div>    
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">	
            <div class="form-group">
            	<label for="descripcion">Cedula</label>
  
            	<input type="text" name="cedula"  class="form-control" value="{{$empleado->cedula}}" placeholder="00000000" >
            </div>
    </div>        
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
            <div class="form-group">
            	<label for="descripcion">Telefono</label>

            	<input type="text" name="telefono" class="form-control" value="{{$empleado->telefono}}" placeholder="0000-0000000">
            </div>
    </div>
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
            <div class="form-group">
                 <label for="direccion">Direccion</label>
                  <input type="text" name="direccion" class="form-control" value="{{$empleado->direccion}}" placeholder="Direccion...">
            </div>
    </div>
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
            <div class="form-group">
                 <label for="email">Email</label>
                  <input type="text" name="email" class="form-control" value="{{$empleado->email}}" placeholder="Email...">
            </div>
    </div>
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
           <div class="form-group">
            <label for="sexo">Sexo</label>
                <select name="sexo" class="form-control">
                            <option value="{{$empleado->sexo}}">{{$empleado->sexo}}</option>
                            <option value="Masculino" selected>Masculino</option>
                            <option value="Femenino">Femenino</option>
                </select>
            </div>
    </div>
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
           <div class="form-group">
            <label for="fecha">Fecha Nacimiento : {{$empleado->fnacimiento}}</label>
                    <input type="date" class="form-control" value="{{$empleado->fnacimiento}}" name="fecha_nacimiento">
            </div>
    </div>
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
           <div class="form-group">
            <label for="fecha">Fecha Ingreso: {{$empleado->fingreso}}</label>
                    <input type="date" class="form-control" value="{{$empleado->fingreso}}" name="fecha_ingreso">
            </div>
    </div>
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
           <div class="form-group">
            <label for="cargo">Cargo:</label>
            <select name="cargo" class="form-control"> 
                     @foreach($cargos as $cc) @if($cc->idcargo==$empleado->idcargo)
                    <option value="{{$cc->idcargo}}">{{$cc->nombre}}</option>
                    @endif
                    @endforeach
            @foreach($cargos as $c)
                            <option value="{{$c->idcargo}}" selected>{{$c->nombre}}</option>
                         @endforeach
                </select>
            </div>
    </div>
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                <div class="form-group">
            			<label for="imagen">Foto: <img src="{{ asset('/img/empleados/'.$empleado->foto)}}" height="150px" width="150px" > </label>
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
function conMayusculas(field) {
            field.value = field.value.toUpperCase()
}
      </script>
@endpush