@extends ('layouts.admin')
@section ('contenido')
<div class="row">     
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <h3>Editar Evento</h3>
            <hr> 
    </div>
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">	
        <form action="{{route('actualizaevento')}}" method="POST" enctype="multipart/form-data" >
          
        {{csrf_field()}}

             <div class="form-group">
            	<label for="nombre">Descripcion</label>
                <input type="hidden" name="id" class="form-control" value="{{$data->idevento}}">
            	<input type="text" name="descripcion" class="form-control" value="{{$data->descripcion}}" onchange="conMayusculas(this)" placeholder="Desripcion...">
             </div> 
    </div>      
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">	   
            <div class="form-group">
            	<label for="Apellido">Inicio</label> 
            	<input type="date" name="inicio" class="form-control" value="{{$data->inicio}}">
            </div>
    </div> 
	    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">	   
           <div class="form-group">
            <label for="sexo">Estatus</label>
                <select name="estatus" class="form-control">
                            <option value="0" <?php if($data->estatus==0){?> selected <?php } ?> >Aperturado</option>
                            <option value="1" <?php if($data->estatus==1){?> selected <?php } ?> >Finalizado</option>
                </select>
            </div>
    </div>	
	<div class="col-lg-2 col-md-2 col-sm-4 col-xs-6">	
                <div class="form-group">
            			<label for="imagen">Patrocinador 1: <img src="{{ asset('/img/empleados/'.$data->patro1)}}" height="150px" width="150px" > </label>
            			<input type="file" name="patro1" >
            		</div>
    </div>
	<div class="col-lg-2 col-md-2 col-sm-4 col-xs-6">	
                <div class="form-group">
            			<label for="imagen">Patrocinador 2: <img src="{{ asset('/img/empleados/'.$data->patro2)}}" height="150px" width="150px" > </label>
            			<input type="file" name="patro2" >
            		</div>
    </div>
	<div class="col-lg-2 col-md-2 col-sm-4 col-xs-6">	
                <div class="form-group">
            			<label for="imagen">Patrocinador 3: <img src="{{ asset('/img/empleados/'.$data->patro3)}}" height="150px" width="150px" > </label>
            			<input type="file" name="patro3" >
            		</div>
    </div>
	<div class="col-lg-2 col-md-2 col-sm-4 col-xs-6">		
                <div class="form-group">
            			<label for="imagen">Patrocinador 4: <img src="{{ asset('/img/empleados/'.$data->patro4)}}" height="150px" width="150px" > </label>
            			<input type="file" name="patro4" >
            		</div>
    </div>
<div class="col-lg-2 col-md-2 col-sm-4 col-xs-6">	
                <div class="form-group">
            			<label for="imagen">Patrocinador 5: <img src="{{ asset('/img/empleados/'.$data->patro5)}}" height="150px" width="150px" > </label>
            			<input type="file" name="patro4" >
            		</div>
    </div>
		<div class="col-lg-2 col-md-2 col-sm-4 col-xs-6">	
                <div class="form-group">
            			<label for="imagen">Patrocinador 6: <img src="{{ asset('/img/empleados/'.$data->patro6)}}" height="150px" width="150px" > </label>
            			<input type="file" name="patro4" >
            		</div>
    </div>
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="form-group">
            	<button class="btn btn-primary" type="submit"><i class="fa fa-save"></i> Actualizar</button>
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