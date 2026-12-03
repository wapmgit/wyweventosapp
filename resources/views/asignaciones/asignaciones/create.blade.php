@extends ('layouts.admin')
@section ('contenido')
<div class="row">     
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <h3>Nueva Asignacion</h3>
            <hr> 
    </div>
    <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">	
        <form action="{{route('guardarasignacion')}}" method="POST" enctype="multipart/form-data" >         
        {{csrf_field()}}

             <div class="form-group">
            	<label for="nombre">Nombre</label>
                @if($errors->first('nombre'))<P class='text-danger'>{{$errors->first('nombre')}}</p>@endif
            	<input type="text" name="nombre" class="form-control" value="{{old('nombre')}}" onchange="conMayusculas(this)"  placeholder="Nombre...">
             </div> 
    </div>      
    <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">	   
            <div class="form-group">
            	<label for="Rif">Nombre Corto</label>
            	<input type="text" name="ncorto" class="form-control" value="" onchange="conMayusculas(this)" maxlength="3" placeholder="Nombre corto...">
            </div>
    </div>  
    <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">	   
            <div class="form-group">
            	<label for="Rif">Salario</label>
                @if($errors->first('salario'))<P class='text-danger'>{{$errors->first('salario')}}</p>@endif
            	<input type="number" name="salario" class="form-control" value="{{old('salario')}}" step="0.1" onchange="conMayusculas(this)" placeholder="Monto...">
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