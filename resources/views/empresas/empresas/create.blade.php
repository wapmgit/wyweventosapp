@extends ('layouts.admin')
@section ('contenido')
<div class="row">     
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <h3>Nueva Empresa</h3>
            <hr> 
    </div>
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">	
        <form action="{{route('guardarempresa')}}" method="POST" enctype="multipart/form-data" >
          
        {{csrf_field()}}

             <div class="form-group">
            	<label for="nombre">Nombre</label>
                @if($errors->first('nombre'))<P class='text-danger'>{{$errors->first('nombre')}}</p>@endif
            	<input type="text" name="nombre" class="form-control" value="{{old('nombre')}}" onchange="conMayusculas(this)"  placeholder="Nombre...">
             </div> 
    </div>      
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">	   
            <div class="form-group">
            	<label for="Rif">Rif</label>
                @if($errors->first('rif'))<P class='text-danger'>{{$errors->first('rif')}}</p>@endif
            	<input type="text" name="rif" class="form-control" value="{{old('rif')}}" onchange="conMayusculas(this)" placeholder="Rif..">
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
            	<label for="descripcion">Telefono</label>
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
            	<label for="descripcion">Representante</label>
            	<input type="text" name="representante"  class="form-control" value="{{old('representante')}}" placeholder="Nombre del Representante" >
            </div>
    </div>        
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                <div class="form-group">
            			<label for="imagen">logo: </label>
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
            field.value = field.value.toUpperCase();
}
      </script>
@endpush