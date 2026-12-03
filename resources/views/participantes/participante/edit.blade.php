@extends ('layouts.admin')
@section ('contenido')
<div class="row">     
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <h3>Editar Participante</h3>
            <hr> 
    </div>
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">	
        <form action="{{route('actualizaparticipante')}}" method="POST" enctype="multipart/form-data" >
          
        {{csrf_field()}}

             <div class="form-group">
            	<label for="nombre">Nombre</label>
                <input type="hidden" name="id" class="form-control" value="{{$data->idparticipante}}">
            	<input type="text" name="nombres" class="form-control" value="{{$data->nombres}}"  placeholder="Nombres...">
             </div> 
    </div>       
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">	
            <div class="form-group">
            	<label for="descripcion">Cedula</label>
  
            	<input type="text" name="cedula"  class="form-control" value="{{$data->cedula}}" placeholder="00000000" >
            </div>
    </div>        
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
            <div class="form-group">
            	<label for="descripcion">Telefono</label>

            	<input type="text" name="telefono" class="form-control" value="{{$data->telefono}}" placeholder="0000-0000000">
            </div>
    </div>
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
            <div class="form-group">
                 <label for="direccion">Direccion</label>
                  <input type="text" name="direccion" class="form-control" value="{{$data->direccion}}" placeholder="Direccion...">
            </div>
    </div>

    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
           <div class="form-group">
            <label for="sexo">Sexo</label>
                <select name="sexo" class="form-control">
                            <option value="Masculino" <?php if($data->sexo=="Masculino"){ echo "selected" ;}?> >Masculino</option>
                            <option value="Femenino" <?php if($data->sexo=="Femenino"){ echo "selected" ;}?>>Femenino</option>
                </select>
            </div>
    </div>
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
           <div class="form-group">
            <label for="fecha">Fecha Nacimiento : {{$data->f_nacimiento}}</label>
                    <input type="date" class="form-control" value="{{$data->f_nacimiento}}" name="fecha_nacimiento">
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