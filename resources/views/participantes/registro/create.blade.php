<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Registro de Participante - Eventos José Rujano El Cóndor de Mérida">
    <meta name="author" content="W&W Systems">

    <title>Registro de Participante | José Rujano - El Cóndor</title>

    <!-- Custom fonts for this template-->
    <link href="{{ asset('libs/fontawesome/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="{{ asset('libs/sbadmin/css/sb-admin-2.min.css') }}" rel="stylesheet">

    <!-- Estilos personalizados y paleta El Cóndor de Mérida -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>

<body class="bg-light">

    <!-- Encabezado superior independiente -->
    <nav class="navbar navbar-dark mb-4 shadow-sm" style="background-color: #006837; border-bottom: 4px solid #FFC107;">
        <div class="container">
            <a class="navbar-brand font-weight-bold" href="#">
                <i class="fas fa-bicycle mr-2" style="color: #FFC107;"></i> José Rujano - El Cóndor
            </a>
            <span class="navbar-text text-white small font-weight-bold d-none d-sm-inline">
                Eventos Deportivos &amp; Ciclismo
            </span>
        </div>
    </nav>

    <!-- Contenido Principal -->
    <main class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-md-12">

                <div class="card shadow-sm border-0" style="border-top: 4px solid #FFC107 !important;">
                    <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                        <h4 class="m-0 font-weight-bold" style="color: #006837;">
                            <i class="fas fa-user-plus mr-2" style="color: #FFC107;"></i>Nuevo Participante
                        </h4>
                        <span class="badge px-3 py-2" style="background-color: #006837; color: #ffffff; font-size: 0.85rem;">
                            <i class="fas fa-trophy mr-1" style="color: #FFC107;"></i>{{$evento->descripcion}}
                        </span>
                    </div>

                    <div class="card-body p-4">
                        <form action="{{ route('saveparticipante') }}" id="formempleado" method="POST" enctype="multipart/form-data">
                            {{ csrf_field() }}

                            <div class="row">
							  <!-- Cédula -->
							   <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                    <label for="cedula" class="font-weight-bold text-dark">Cédula / Documento <span class="text-danger">*</span></label>
                                    <input type="number" name="cedula" id="cedula" required class="form-control" value="{{ old('cedula') }}" placeholder="00000000">
                                    <input type="hidden" name="evento" id="idevento"  class="form-control" value="{{ $evento->idevento }}" >
                                    <input type="hidden" name="participant_id" id="id_participante"  class="form-control" value="" >
                                    @if($errors->has('cedula'))
                                        <small class="text-danger d-block mt-1"><strong>{{ $errors->first('cedula') }}</strong></small>
                                    @endif
                                </div>
                                <!-- Nombres -->
                                <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                    <label for="nombres" class="font-weight-bold text-dark">Nombres y Apellidos <span class="text-danger">*</span></label>
                                    <input type="text" name="nombres" id="nombres" class="form-control" required value="{{ old('nombres') }}" onchange="conMayusculas(this)" placeholder="Nombres y Apellidos...">
                                    @if($errors->has('nombres'))
                                        <small class="text-danger d-block mt-1"><strong>{{ $errors->first('nombres') }}</strong></small>
                                    @endif
                                </div>

                              
                             

                                <!-- Teléfono -->
                                <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                    <label for="telefono" class="font-weight-bold text-dark">Teléfono</label>
                                    <input type="text" name="telefono" id="telefono" class="form-control" value="{{ old('telefono') }}" placeholder="0000-0000000">
                                    @if($errors->has('telefono'))
                                        <small class="text-danger d-block mt-1"><strong>{{ $errors->first('telefono') }}</strong></small>
                                    @endif
                                </div>

                                <!-- Dirección -->
                                <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                    <label for="direccion"  class="font-weight-bold text-dark">Dirección</label>
                                    <input type="text" name="direccion" id="direccion" class="form-control" value="{{ old('direccion') }}" placeholder="Dirección...">
                                </div>

                                <!-- Sexo -->
                                <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                    <label for="sexo" class="font-weight-bold text-dark">Sexo</label>
                                    <select name="sexo" id="sexo" class="form-control">
                                        <option value="Masculino" {{ old('sexo') == 'Masculino' ? 'selected' : '' }}>Masculino</option>
                                        <option value="Femenino" {{ old('sexo') == 'Femenino' ? 'selected' : '' }}>Femenino</option>
                                    </select>
                                </div>

                                <!-- Fecha de Nacimiento -->
                                <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                    <label for="fecha_nacimiento" class="font-weight-bold text-dark">Fecha de Nacimiento <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="fecha_nacimiento" required name="fecha_nacimiento" value="{{ old('fecha_nacimiento') }}">
                                </div>

                                <!-- Botones de Acción -->
                                <div class="col-12 mt-3 pt-3 border-top d-flex justify-content-end align-items-center">
                                    <button class="btn btn-secondary mr-2 px-4" type="reset">
                                        <i class="fas fa-eraser mr-1"></i> Cancelar
                                    </button>
                                    <button class="btn px-4 font-weight-bold" type="submit" id="btn_save" style="background-color: #006837; color: #ffffff; border: 1px solid #006837;">
                                        <i class="fas fa-save mr-1" style="color: #FFC107;"></i> Guardar
                                    </button>
									<button style="display:none" class="btn px-4 font-weight-bold" type="button" id="btn_compro" style="background-color: #006837; color: #ffffff; border: 1px solid #006837;">
                                        <i  class="fas fa-trophy mr-1" style="color: #FFC107;"></i> Comprobante
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="text-center mt-3 text-muted small">
                    <strong>W&amp;W Systems</strong> — Plataforma de Eventos Deportivos.
                </div>

            </div>
        </div>
    </main>

    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('libs/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{ asset('libs/jquery-easing/jquery.easing.min.js') }}"></script>

    <!-- Custom scripts for all pages-->
    <script src="{{ asset('libs/sbadmin/js/sb-admin-2.min.js') }}"></script>

    <script>
	$(document).ready(function(){
		$('#fecha_nacimiento').on('change blur', function () {
    var fechaIngresada = $(this).val();
    var hoy = new Date().toISOString().split('T')[0];

    if (fechaIngresada && fechaIngresada > hoy) {
        alert('La fecha de nacimiento no puede ser mayor a la fecha actual.');
        $(this).val('');
        $(this).focus();
    }
});
$("#cedula").on("change", function () {
    var cedulaVal = $.trim($(this).val());
    if (!cedulaVal) {
        $("#id_participante").val("");
        return;
    }

    var form2 = $("#formempleado");
    var url2 = '{{ route("validaparticipante") }}';
    var data2 = form2.serialize();

    $.post(url2, data2, function (result2) {
        console.log(result2);
        // Si existe el participante en la respuesta
        if (result2 &&  result2.participante) {
            var p = result2.participante;

            // Guarda el ID para indicar actualización
            $("#id_participante").val(p.idparticipante || p.id || "");

            // Rellena los campos con su información actual
            $('input[name="nombres"]').val((p.nombres || "").toUpperCase());
            $('input[name="telefono"]').val(p.telefono || "");
            $('input[name="direccion"]').val(p.direccion || "");
            if (p.sexo) {
                $('select[name="sexo"]').val(p.sexo);
            }
            if (p.f_nacimiento || p.f_nacimiento) {
                $('input[name="fecha_nacimiento"]').val(p.f_nacimiento || p.f_nacimiento);
            }			
			$('#btn_save').html('<i class="fas fa-check-circle mr-1" style="color: #FFC107;"></i> Participar');
        }  
		if (result2 && result2.existe) {
		
			   var p = result2.participante;
			   var d = result2.inscrito_data;
	alert('El Particpante ya Se Encuentra Inscrito, COD#'+d.idevento+'00'+d.idep);
            // Guarda el ID para indicar actualización
            $("#id_participante").val(p.idparticipante || p.id || "");

            // Rellena los campos con su información actual
            $('input[name="nombres"]').val((p.nombres || "").toUpperCase());
            $('input[name="telefono"]').val(p.telefono || "");
            $('input[name="direccion"]').val(p.direccion || "");
            if (p.sexo) {
                $('select[name="sexo"]').val(p.sexo);
            }
            if (p.f_nacimiento || p.f_nacimiento) {
                $('input[name="fecha_nacimiento"]').val(p.f_nacimiento || p.f_nacimiento);
            }
			$('#btn_compro').show();
			$('#btn_save').hide();
		}
		else {
            // Si no existe, limpia el ID para que haga un registro nuevo (create)
            $("#id_participante").val("");
        }
    });
});
$('#btn_compro').click(function () {
    var idp = $.trim($("#id_participante").val());
    var evento = $.trim($("#idevento").val());
	var filtro = idp+'_'+evento;
    if (!idp) {
        alert("Primero debes seleccionar o registrar un participante.");
        return;
    }

    var url = "{{ route('comprobante', ['id' => '__ID__']) }}";
    window.location.href = url.replace('__ID__', encodeURIComponent(filtro));
});
        });

        function conMayusculas(field) {
            field.value = field.value.toUpperCase();
        }
    </script>

</body>

</html>