@extends ('layouts.admin')
@section ('contenido')
<div class="row">     
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <h3>Editar Empresa</h3>
            <hr> 
    </div>
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">	
        <form action="{{route('actualizaempresa')}}" method="POST" enctype="multipart/form-data" >
          
        {{csrf_field()}}

             <div class="form-group">
            	<label for="nombre">Nombre</label>
                <input type="hidden" name="id" class="form-control" value="{{$empresa->idempresa}}">
            	<input type="text" name="nombre" class="form-control" value="{{$empresa->nombre}}" onchange="conMayusculas(this)" placeholder="Nombre...">
             </div> 
    </div>      
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">	   
            <div class="form-group">
            	<label for="Apellido">Rif</label>
 
            	<input type="text" name="rif" class="form-control" value="{{$empresa->rif}}" onchange="conMayusculas(this)" placeholder="Rif...">
            </div>
    </div>    
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">	
            <div class="form-group">
            	<label for="descripcion">Email</label>
  
            	<input type="text" name="email"  class="form-control" value="{{$empresa->email}}"  >
            </div>
    </div>        
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
            <div class="form-group">
            	<label for="descripcion">Telefono</label>

            	<input type="text" name="telefono" class="form-control" value="{{$empresa->telefono}}" placeholder="0000-0000000">
            </div>
    </div>
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
            <div class="form-group">
                 <label for="direccion">Direccion</label>
                  <input type="text" name="direccion" class="form-control" value="{{$empresa->direccion}}" placeholder="Direccion...">
            </div>
    </div>
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">	
            <div class="form-group">
            	<label for="descripcion">Representante</label>
            	<input type="text" name="representante"  class="form-control" value="{{$empresa->representante}}" placeholder="Nombre del Representante" >
            </div>
    </div>   
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                <div class="form-group">
            			<label for="imagen">Foto: <img src="{{ asset('/img/empleados/'.$empresa->logo)}}" height="150px" width="150px" > </label>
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