@extends ('layouts.admin')
@section ('contenido')
<div class="row">     
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <h3>Nuevo Cargo</h3>
            <hr> 
    </div>
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">	
        <form action="{{route('guardarcargo')}}" method="POST" enctype="multipart/form-data" >         
        {{csrf_field()}}

             <div class="form-group">
            	<label for="nombre">Nombre</label>
                @if($errors->first('nombre'))<P class='text-danger'>{{$errors->first('nombre')}}</p>@endif
            	<input type="text" name="nombre" class="form-control" value="{{old('nombre')}}" onchange="conMayusculas(this)"  placeholder="Nombre...">
             </div> 
    </div>      
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">	   
            <div class="form-group">
            	<label for="Rif">Salario Mensual</label>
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