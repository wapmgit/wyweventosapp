@extends ('layouts.admin')
@section ('contenido')
<div class="row">     
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <h3>Editar Deduccion</h3>
            <hr> 
    </div>
    <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">	
        <form action="{{route('actualizadeduccion')}}" method="POST" enctype="multipart/form-data" >
          
        {{csrf_field()}}

             <div class="form-group">
            	<label for="nombre">Nombre</label>
                <input type="hidden" name="id" class="form-control" value="{{$deduccion->iddeduccion}}">
            	<input type="text" name="nombre" class="form-control" value="{{$deduccion->nombre}}" onchange="conMayusculas(this)" placeholder="Nombre...">
             </div> 
    </div>      
    <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">	   
            <div class="form-group">
            	<label for="Rif">Nombre Corto</label>
            	<input type="text" name="ncorto" class="form-control" value="{{$deduccion->nombrecorto}}" onchange="conMayusculas(this)" maxlength="3" placeholder="Nombre corto...">
            </div>
    </div>  
    <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">	   
            <div class="form-group">
            	<label for="Apellido">Salario</label>
 
            	<input type="number" name="salario" class="form-control" step="0.1" value="{{$deduccion->monto}}" onchange="conMayusculas(this)" placeholder="Apellido...">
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