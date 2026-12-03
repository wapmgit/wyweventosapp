<div class="modal fade modal-slide-in-right  " aria-hidden="true"
role="dialog" tabindex="-1" id="modaleliminar{{$p->idempleado}}">
<form action="{{route('eliminarregistro')}}" method="POST" enctype="multipart/form-data" >
{{csrf_field()}}
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-primary">
			    <div class="modal-header ">
                     <h5 class="modal-title">Eliminar Registro Empleado </h5>
				     <button type="button" class="close" data-dismiss="modal" 
			        	aria-label="Close">
                     <span aria-hidden="true">×</span>
                      </button>
                 
			    </div>
	    	</div>
			<div class="modal-body">
				<div class="row">			
				<label> Confirma eliminar el Registro de {{$p -> nombre}}?</label>	
                <input type="hidden" name="varidnomina" class="form-control" value="{{$nomina->idnomina}}">
                <input type="hidden" name="varidempleado" class="form-control" value="{{$p->idempleado}}">		
			    </div>  <!-- del row -->
		</div>  <!-- del modal body-->
			<div class="modal-primary">
			    <div class="modal-footer">
                    <div class="form-group">
                    <button type="button" class="btn btn-default btn-outline pull-left" data-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary btn-outline pull-right">Confirmar</button>
                    </div>
		    	</div>
			</div>
	</div>
			
    </form>   
</div>