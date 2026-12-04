@extends ('layouts.admin')
@section ('contenido')
<div class="row">     
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <h3>Nuevo Evento</h3>
            <hr> 
    </div>
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">	
        <form action="{{route('guardarevento')}}" method="POST" enctype="multipart/form-data" >
          
        {{csrf_field()}}

             <div class="form-group">
            	<label for="nombre">Descripcion</label>
                @if($errors->first('descripcion'))<P class='text-danger'>{{$errors->first('descripcion')}}</p>@endif
            	<input type="text" name="descripcion" class="form-control" value="{{old('descripcion')}}" onchange="conMayusculas(this)"  placeholder="Descripcion...">
             </div> 
    </div>      
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">	   
            <div class="form-group">
            	<label for="Rif">Fecha Inicio</label>
                @if($errors->first('inicio'))<P class='text-danger'>{{$errors->first('inicio')}}</p>@endif
            	<input type="date" name="inicio" class="form-control" value="{{old('inicio')}}" >
            </div>
    </div>   
    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                <div class="form-group">
            			<label for="imagen">Patrocinador 1: </label>
            			<input type="file" name="patro1" >
            		</div>
    </div>
	     <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                <div class="form-group">
            			<label for="imagen">Patrocinador 2: </label>
            			<input type="file" name="patro2" >
            		</div>
    </div>
	    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                <div class="form-group">
            			<label for="imagen">Patrocinador 3: </label>
            			<input type="file" name="patro3" >
            		</div>
    </div>
	     <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                <div class="form-group">
            			<label for="imagen">Patrocinador 4: </label>
            			<input type="file" name="patro4" >
            		</div>
    </div>
		  <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                <div class="form-group">
            			<label for="imagen">Patrocinador 5: </label>
            			<input type="file" name="patro5" >
            		</div>
    </div>
		    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                <div class="form-group">
            			<label for="imagen">Patrocinador 6: </label>
            			<input type="file" name="patro6" >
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