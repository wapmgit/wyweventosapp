<div class="modal fade modal-slide-in-right  " aria-hidden="true"
role="dialog" tabindex="-1" id="prestamomodal-{{$cat->idempleado}}">
<form action="{{route('guardarprestamo')}}" method="POST" enctype="multipart/form-data" >
{{csrf_field()}}
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-primary">
			    <div class="modal-header ">
                     <h5 class="modal-title">Crear Prestamo a Empleado </h5>
				     <button type="button" class="close" data-dismiss="modal" 
			        	aria-label="Close">
                     <span aria-hidden="true">×</span>
                      </button>
                 
			    </div>
	    	</div>
			<div class="modal-body">
				<div class="row">
                    <div class="col-lg-12 col-sm-12 col-md-12 col-xs-12">
						 <div class="form-group">
                         <h5>Empleado: {{ $cat->nombre}} {{ $cat->apellido}}</h5>							
						</div>
					</div>
					<div class="col-lg-12 col-sm-12 col-md-12 col-xs-12">
						 <div class="form-group">
							    <label for="nombre">Monto</label>
							<input type="text" name="monto" id=" monto" required value="" class="form-control" placeholder="Monto...">
						</div>
					</div>			
				    <div class="col-lg-12 col-sm-12 col-md-12 col-xs-12">
					  <div class="form-group">
					    <label for="descripcion">Dias credito</label>
					    <input type="text" name="dias" class="form-control" placeholder="Dias...">
				        </div>
				    </div>
                    <div class="col-lg-12 col-sm-12 col-md-12 col-xs-12">
					  <div class="form-group">
					    <label for="descripcion">Referencia</label>
					    <input type="text" name="referencia" class="form-control" placeholder="Referencia...">
						<input type="hidden" name="idempleado" value="{{$cat->idempleado}}" >
				        </div>
				    </div>						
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