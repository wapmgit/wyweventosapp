<div class="modal fade modal-slide-in-right" aria-hidden="true"
role="dialog" tabindex="-1" id="modal-{{$cat->idregistro}}">
<form action="{{route('guardagestion')}}" method="POST" enctype="multipart/form-data" >
{{csrf_field()}}
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-primary">
			    <div class="modal-header ">
                     <h5 class="modal-title">Registrar Cilindrada </h5>
				     <button type="button"  class="close" data-dismiss="modal" 
			        	aria-label="Close">
                     <span aria-hidden="true">×</span>
                      </button>
                 
			    </div>
	    	</div>
			<div class="modal-body">
				<div class="row">
                    <div class="col-lg-12 col-sm-12 col-md-12 col-xs-12">
						 <div class="form-group">
                         <h5>Empresa: {{ $cat->nombre}} {{ $cat->rif}}</h5>							
						</div>
					</div>
					<div class="col-lg-12 col-sm-12 col-md-12 col-xs-12">
						 <div class="form-group">
							    <label for="nombre">Kg</label>
							<input type="number" name="kg" id="kg" required value="" min="1" class="form-control" placeholder="Kg...">
							<input type="hidden" name="tipo"    value="1" class="form-control">
							<input type="hidden" name="registro"   value="{{$cat->idregistro}}" class="form-control">
						</div>
					</div>	
					<div  class="col-lg-12 col-sm-12 col-md-12 col-xs-12" id="venta" style="display:none">
					
					<div  class="col-lg-12 col-sm-12 col-md-12 col-xs-12">
						 <div class="form-group">
							    <label for="nombre">Monto </label>
							<input type="number" name="monto"   value=""  class="form-control" placeholder="$...">
						</div>
					</div>	
					<div  class="col-lg-12 col-sm-12 col-md-12 col-xs-12">
						 <div class="form-group">
							    <label for="nombre">Descripcion </label>
							<input type="text" name="descripcion"  value="" class="form-control" placeholder="Cliente/Descripcion...">
						</div>
					</div>	
					</div>	
				    <div class="col-lg-12 col-sm-12 col-md-12 col-xs-12">
					  <div class="form-group">
					    <label for="descripcion">Fecha</label>
					    <input type="date" name="fecha" class="form-control" >
				        </div>
				    </div>					
			    </div>  <!-- del row -->
		</div>  <!-- del modal body-->
			<div class="modal-primary">
			    <div class="modal-footer">
                    <div class="form-group">
                    <button type="button"class="btn btn-default btn-outline pull-left" data-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary btn-outline pull-right">Confirmar</button>
                    </div>
		    	</div>
			</div>
	</div>
			
    </form>   
</div>
</div>