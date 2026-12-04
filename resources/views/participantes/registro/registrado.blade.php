<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Comprobante de Inscripción - Eventos José Rujano El Cóndor de Mérida">
    <meta name="author" content="W&W Systems">

    <title>Participante Registrado | {{ $evento->descripcion ?? 'José Rujano - El Cóndor' }}</title>

    <!-- Custom fonts for this template-->
    <link href="{{ asset('libs/fontawesome/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="{{ asset('libs/sbadmin/css/sb-admin-2.min.css') }}" rel="stylesheet">

    <!-- Estilos personalizados y paleta El Cóndor de Mérida -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
<style>
        .dato-box {
            background-color: #f8f9fa;
            border-left: 4px solid #006837;
            border-radius: 0.35rem;
            padding: 0.75rem 1rem;
            height: 100%;
        }
        .dato-label {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #6c757d;
            font-weight: 700;
            display: block;
            margin-bottom: 0.2rem;
        }
        .dato-valor {
            font-size: 1rem;
            font-weight: 700;
            color: #212529;
        }
        .sponsor-card {
            background-color: #ffffff;
            border: 1px solid #e3e6f0;
            border-radius: 0.5rem;
            padding: 0.75rem;
            height: 150px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .sponsor-card img {
            max-height: 120px;
            max-width: 100%;
            object-fit: contain;
        }

        /* ==========================================
           Estilos exclusivos para Impresión (@media print)
           ========================================== */
        @media print {
            @page {
                size: letter portrait;
                margin: 10mm;
            }

            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                box-shadow: none !important;
            }

            html, body {
                background-color: #ffffff !important;
                font-size: 12px !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .no-print {
                display: none !important;
            }

            nav.navbar {
                margin-bottom: 10px !important;
                padding: 6px 12px !important;
                background-color: #006837 !important;
                border-bottom: 3px solid #FFC107 !important;
            }

            nav.navbar .navbar-brand {
                font-size: 1rem !important;
                color: #ffffff !important;
            }

            main.container {
                max-width: 100% !important;
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .card {
                border: 1px solid #d1d3e2 !important;
                border-top: 4px solid #FFC107 !important;
                margin: 0 !important;
            }

            .card-header {
                padding: 8px 14px !important;
                background-color: #ffffff !important;
            }

            .card-header h4 {
                font-size: 1.05rem !important;
            }

            .card-body {
                padding: 12px 14px !important;
            }

            .alert {
                padding: 6px 12px !important;
                margin-bottom: 10px !important;
                font-size: 0.85rem !important;
            }

            /* Mantiene 2 columnas limpias al imprimir sin partir cajas */
            .row {
                display: flex !important;
                flex-wrap: wrap !important;
            }

            .col-lg-6, .col-md-6, .col-sm-12 {
                width: 50% !important;
                flex: 0 0 50% !important;
                max-width: 50% !important;
                padding-left: 6px !important;
                padding-right: 6px !important;
                margin-bottom: 8px !important;
                break-inside: avoid !important;
                page-break-inside: avoid !important;
            }

            .dato-box {
                padding: 6px 10px !important;
                background-color: #f8f9fa !important;
                border-left: 3px solid #006837 !important;
            }

            .dato-label {
                font-size: 0.68rem !important;
                margin-bottom: 1px !important;
            }

            .dato-valor {
                font-size: 0.9rem !important;
            }

            /* Patrocinadores compactos en una fila de 4 al imprimir */
			hr.my-4 {
                margin-top: 8px !important;
                margin-bottom: 8px !important;
            }

            .sponsor-col-print {
                width: 33.333% !important;
                flex: 0 0 33.333% !important;
                max-width: 33.333% !important;
                padding-left: 5px !important;
                padding-right: 5px !important;
                margin-bottom: 6px !important;
                break-inside: avoid !important;
                page-break-inside: avoid !important;
            }

            .sponsor-card {
                height: 70px !important;
                padding: 4px !important;
            }

            .sponsor-card img {
                max-height: 58px !important;
            }
        }
    </style>
</head>

<body class="bg-light">

    <!-- Encabezado superior independiente -->
    <nav class="navbar navbar-dark mb-4 shadow-sm" style="background-color: #006837; border-bottom: 4px solid #FFC107;">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand font-weight-bold mb-0" href="#">
                <i class="fas fa-bicycle mr-2" style="color: #FFC107;"></i>{{ $evento->descripcion }}
            </a>
            <span class="badge px-3 py-2 d-none d-sm-inline-block" style="background-color: #FFC107; color: #111111; font-weight: 700;">
                <i class="fas fa-trophy mr-1"></i> El Cóndor de Mérida
            </span>
        </div>
    </nav>

    <!-- Contenido Principal -->
    <main class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-md-12">

                <div class="card shadow-sm border-0" style="border-top: 4px solid #FFC107 !important;">
                    <div class="card-header bg-white py-3 d-flex flex-wrap align-items-center justify-content-between">
                        <h4 class="m-0 font-weight-bold" style="color: #006837;">
                            <i class="fas fa-check-circle mr-2" style="color: #FFC107;"></i>Participante Registrado #{{$data ->idparticipante}}
                        </h4>
                        <span class="badge px-3 py-2 mt-2 mt-sm-0" style="background-color: #006837; color: #ffffff;">
                            Inscripción Confirmada
                        </span>
                    </div>

                    <div class="card-body p-4">
                        <div class="alert alert-success border-0 mb-4" style="background-color: #eaf6ef; color: #004d28;">
                            <i class="fas fa-medal mr-2" style="color: #006837;"></i>
                            ¡Listo! Los datos del participante quedaron registrados para el evento <strong>{{ $evento->descripcion }}</strong>.
                        </div>

                        <div class="row">
                            <!-- Nombres -->
                            <div class="col-lg-6 col-md-6 col-sm-12 mb-3">
                                <div class="dato-box">
                                    <span class="dato-label">Nombres y Apellidos</span>
                                    <span class="dato-valor">{{ $data->nombres }}</span>
                                </div>
                            </div>

                            <!-- Cédula -->
                            <div class="col-lg-6 col-md-6 col-sm-12 mb-3">
                                <div class="dato-box">
                                    <span class="dato-label">Cédula / Documento</span>
                                    <span class="dato-valor">{{ $data->cedula }}</span>
                                </div>
                            </div>

                            <!-- Teléfono -->
                            <div class="col-lg-6 col-md-6 col-sm-12 mb-3">
                                <div class="dato-box">
                                    <span class="dato-label">Teléfono</span>
                                    <span class="dato-valor">{{ $data->telefono ?: 'No registrado' }}</span>
                                </div>
                            </div>

                            <!-- Dirección -->
                            <div class="col-lg-6 col-md-6 col-sm-12 mb-3">
                                <div class="dato-box">
                                    <span class="dato-label">Dirección</span>
                                    <span class="dato-valor">{{ $data->direccion ?: 'No registrada' }}</span>
                                </div>
                            </div>

                            <!-- Sexo -->
                            <div class="col-lg-6 col-md-6 col-sm-12 mb-3">
                                <div class="dato-box">
                                    <span class="dato-label">Sexo</span>
                                    <span class="dato-valor">{{ $data->sexo }}</span>
                                </div>
                            </div>

                            <!-- Fecha de Nacimiento -->
                            <div class="col-lg-6 col-md-6 col-sm-12 mb-3">
                                <div class="dato-box">
                                    <span class="dato-label">Fecha de Nacimiento</span>
                                    <span class="dato-valor">{{ $data->f_nacimiento }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Patrocinadores -->
   @if(!empty($evento->patro1) || !empty($evento->patro2) || !empty($evento->patro3) || !empty($evento->patro4) || !empty($evento->patro5) || !empty($evento->patro6))
                            <hr class="my-4">
                            <h6 class="font-weight-bold text-dark mb-3">
                                <i class="fas fa-handshake mr-1" style="color: #006837;"></i> Patrocinadores del Evento
                            </h6>
                            <div class="row">
                                @if(!empty($evento->patro1))
                                    <div class="col-4 col-md-4 col-sm-4 sponsor-col-print mb-3">
                                        <div class="sponsor-card">
                                            <img src="{{ asset('/img/empleados/' . $evento->patro1) }}" alt="Patrocinador 1">
                                        </div>
                                    </div>
                                @endif

                                @if(!empty($evento->patro2))
                                    <div class="col-4 col-md-4 col-sm-4 sponsor-col-print mb-3">
                                        <div class="sponsor-card">
                                            <img src="{{ asset('/img/empleados/' . $evento->patro2) }}" alt="Patrocinador 2">
                                        </div>
                                    </div>
                                @endif

                                @if(!empty($evento->patro3))
                                    <div class="col-4 col-md-4 col-sm-4 sponsor-col-print mb-3">
                                        <div class="sponsor-card">
                                            <img src="{{ asset('/img/empleados/' . $evento->patro3) }}" alt="Patrocinador 3">
                                        </div>
                                    </div>
                                @endif

                                @if(!empty($evento->patro4))
                                    <div class="col-4 col-md-4 col-sm-4 sponsor-col-print mb-3">
                                        <div class="sponsor-card">
                                            <img src="{{ asset('/img/empleados/' . $evento->patro4) }}" alt="Patrocinador 4">
                                        </div>
                                    </div>
                                @endif

                                @if(!empty($evento->patro5))
                                    <div class="col-4 col-md-4 col-sm-4 sponsor-col-print mb-3">
                                        <div class="sponsor-card">
                                            <img src="{{ asset('/img/empleados/' . $evento->patro5) }}" alt="Patrocinador 5">
                                        </div>
                                    </div>
                                @endif

                                @if(!empty($evento->patro6))
                                    <div class="col-4 col-md-4 col-sm-4 sponsor-col-print mb-3">
                                        <div class="sponsor-card">
                                            <img src="{{ asset('/img/empleados/' . $evento->patro6) }}" alt="Patrocinador 6">
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endif
                        <!-- Acciones -->
                        <div class="mt-4 pt-3 border-top d-flex flex-wrap justify-content-end no-print">
                            <button type="button" onclick="window.print()" class="btn btn-secondary mr-2 mb-2 px-4">
                                <i class="fas fa-print mr-1"></i> Imprimir Comprobante
                            </button>
                            <a href="{{ url()->previous() }}" class="btn mb-2 px-4 font-weight-bold" style="background-color: #006837; color: #ffffff;">
                                <i class="fas fa-user-plus mr-1" style="color: #FFC107;"></i> Registrar Otro Participante
                            </a>
                        </div>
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

</body>

</html>