
	<div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
		<form action="{{route('reportenomina')}}" method="GET"  enctype="multipart/form-data" >
            {{csrf_field()}}
		<div class="form-group">
				<input type="date" class="form-control" name="searchText"  value="{{$searchText}}">
		</div>
	</div>

	<div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
		<div class="form-group">
		<input type="date" class="form-control" name="searchText2" value="{{$searchText2}}">
		</div>	
	</div>

	<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
		<div class="form-group">
			<span class="input-group-btn">
			<button type="submit" class="btn btn-primary">consultar</button>
			</span>
		</div>
</form>
	</div>
