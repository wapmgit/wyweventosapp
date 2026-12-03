<div class="modal fade modal-slide-in-right" aria-hidden="true"
role="dialog" tabindex="-1" id="sociedad-{{$cat->idregistro}}">
<form action="{{route('guardasociedad')}}" method="POST" enctype="multipart/form-data" >
{{csrf_field()}}
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-primary">
			    <div class="modal-header ">
                     <h5 class="modal-title">Registrar Distribucion a Socios </h5>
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
					<div class="col-lg-6 col-sm-6 col-md- col-xs-6">
						 <div class="form-group">
							    <label for="nombre">Socio</label>
							<input type="text" name="reg[]"   value="Humberto Andrade" readonly class="form-control">
							<input type="hidden" name="ids[]"   value="1"  class="form-control">
							<input type="hidden" name="registro"   value="{{$cat->idregistro}}" class="form-control">
							<input type="hidden" name="kgtrilla"   value="{{$cat->kgtrilla}}" class="form-control">
						</div>
					</div>			
					<div class="col-lg-6 col-sm-6 col-md- col-xs-6">
						 <div class="form-group">
							    <label for="nombre">Porcentaje</label>
							<input type="number" name="p[]"   value="0" min="0" class="form-control">
						</div>
					</div>	
					<div class="col-lg-6 col-sm-6 col-md- col-xs-6">
						 <div class="form-group">
							<input type="text" name="reg[]"   value="Alejandro Garcia" readonly class="form-control">
							<input type="hidden" name="ids[]"   value="2"  class="form-control">
						</div>
					</div>			
					<div class="col-lg-6 col-sm-6 col-md- col-xs-6">
						 <div class="form-group">
							<input type="number" name="p[]"   value="0" min="0"  class="form-control">
						</div>
					</div>				
					<div class="col-lg-6 col-sm-6 col-md- col-xs-6">
						 <div class="form-group">
							<input type="text" name="reg[]"   value="Jose Luis Andrade" readonly class="form-control">
							<input type="hidden" name="ids[]"   value="3"  class="form-control">
						</div>
					</div>			
					<div class="col-lg-6 col-sm-6 col-md- col-xs-6">
						 <div class="form-group">
							<input type="number" name="p[]"   value="0" min="0"  class="form-control">
						</div>
					</div>	
					<div class="col-lg-6 col-sm-6 col-md- col-xs-6">
						 <div class="form-group">
							<input type="text" name="reg[]"   value="Luis Alejandro Andrade" readonly class="form-control">
							<input type="hidden" name="ids[]"   value="4"  class="form-control">
						</div>
					</div>			
					<div class="col-lg-6 col-sm-6 col-md- col-xs-6">
						 <div class="form-group">
							<input type="number" name="p[]"   value="0" min="0"  class="form-control">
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