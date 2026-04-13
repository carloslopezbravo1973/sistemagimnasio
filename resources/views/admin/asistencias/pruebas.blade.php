@extends('adminlte::page')


@section('content_header')
<div class="container-fluid">
    <div class="row mb-2 mx-2">
        <div class="col-sm-6">
            <h1 class="m-0"><b>MODULO ASISTENCIAS</b></h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}"><b>INICIO</b></a></li>
                <li class="breadcrumb-item active"><b>MODULO ASISTENCIAS</b></li>
            </ol>
        </div>
    </div>
</div>
<hr>
@stop

@section('content')
<div class="row mx-3">
    <div class="col-md-4">
        <div class="card card-outline card-warning shadow">
            <div class="card-header">
                <h3 class="card-title"><b>INGRESE SU CODIGO-QR</b></h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="prueba">
                    <div id="reader"></div>
                    <div id="result"></div>
                </div>
            </div>
        </div>
        <div class="card card-outline card-warning shadow">
            <div class="card-header">
                <h3 class="card-title"><b>REGISTRO DE ASISTENCIAS</b></h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for=""><b>BUSCAR SUSCRIPCIONES :</b></label>
                            <div class="input-group mb-1">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-check-circle"></i></span>
                                </div>
                                <select name="" id="suscripcion_id" class="form-control">
                                    <option value="">Buscar suscripcion...</option>
                                    @foreach ($suscripciones as $value)
                                        <option value="{{ $value->id }}">Plan: {{ $value->tarifa->nombre }} -
                                            Cliente:
                                            {{ $value->cliente->nombres }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card card-outline card-warning shadow">
            <div class="card-header">
                <h3 class="card-title"><b>INGRESE SU CODIGO-QR</b></h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="preview-container">
                            <video id="preview"></video>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-12" style="text-align: center;">
                        <div class="form-group">
                            <button type="button" class="btn btn-success mr-1" onclick="iniciarCamara()"><b>INICIAR
                                    CAMARA</b></button>
                            <button type="button" class="btn btn-danger" onclick="apagarCamara()"><b>APAGAR
                                    CAMARA</b></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div id="info_suscripcion"></div>

        @php
            $fecha_actual = \Carbon\Carbon::today();
        @endphp
        <form action="{{url('/admin/asistencias/registro')}}" method="post" id="form_cancel_ticket">
            @csrf
            <input type="text" name="codigo" id="codigo">
            @foreach ($suscripciones as $item)
                <input type="text" name="codigo_qr" value="{{ $item->cliente->codigo_qr }}">
                <input type="text" name="fecha_asistencia" value="{{ $fecha_actual }}">
                <input type="text" name="suscripcion_id" value="{{ $item->id }}">
            @endforeach
        </form>
        <div class="asitencia" style="display: none;" id="datos_asistencias">
            <div class="header_asistencia">
                <h1 id="nombres"></h1>
                <h1 id="numero_documento"></h1>

                <img src="" id="foto_estudiante" alt="foto" class="img-circle elevation-1"
                    style="max-width: 85px; height: auto;">
            </div>
            <div class="summary_cards">
                <table>
                    <tr>
                        <td style="text-align: center;">
                            <b>PLAN NOMBRE</b><br>
                            <b id="nombre_plan"></b><br>
                            <b id="fecha_inicio"></b><br>
                        </td>
                        <td style="text-align: center; border-left: 1px solid #c3c5c5ff;">
                            <b style="color: red;">VENCIMIENTO</b><br>
                            <b id="fecha_final"></b><br>
                            <span class="badge badge-warning p-2 elevation-1" id="dias_restantes"></span><br>
                        </td>
                        <td style="text-align: center; border-left: 1px solid #c3c5c5ff;">
                            <b>HORA ENTRADA</b><br>
                            <b id="hora_ingreso"></b><br><br>
                        </td>
                        <td style="text-align: center; border-left: 1px solid #c3c5c5ff;">
                            <b>ESTADO</b><br>
                            <b id="hora_salida"></b><br><br>
                        </td>
                        <td style="text-align: center; border-left: 1px solid #c3c5c5ff;">
                            <b>FECHA ASISTENCIA</b><br>
                            <b id="fecha_asistencia"></b><br><br>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="card card-outline card-warning shadow">
            <div class="card-header">
                <h3 class="card-title"><b>REGISTRO DE ASISTENCIAS</b></h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div id='calendar'></div>
            </div>
        </div>
    </div>
</div>
<br>

<audio id="audioScaner" src="{{ asset('assets/sonido.mp3') }}"></audio>
@stop

@section('css')
<style>
    .asitencia {
        width: 100%;
        background-color: #fff;
        box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .15) !important;
        border-radius: 4px;
        color: #000;
    }

    .header_asistencia {
        text-align: center;
        margin-bottom: 40px;
        background-color: #ffc107;
        padding: 10px;
        border-top-left-radius: 4px;
        border-top-right-radius: 4px;
        height: 100px;
    }

    .header_asistencia h1 {
        color: #000;
        font-size: 20px;
        margin: 0;
        padding: 0;
        font-weight: bold;
    }

    .summary_cards {
        display: flex;
        justify-content: space-between;
        margin-bottom: 25px;
        gap: 35px;
        padding: 10px 15px;
    }

    table {
        width: 100%;
    }

    .prueba {
        display: flex;
        justify-content: center;
        align-items: center;
    }

    #reader {
        width: 600px;
    }

    #result {
        text-align: center;
        font-size: 1.5rem;
    }

    .preview-container {
        flex-direction: column;
        align-items: center;
        justify-content: center;
        display: flex;
        width: 100%;
        overflow: hidden;
    }
</style>
@stop

@section('js')
<script type="text/javascript"
    src="https://rawcdn.githack.com/schmich/instascan-builds/master/instascan.min.js"></script>

<script src="{{ asset('assets/js/qrcodeEscanner.js') }}"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            locale: 'es', // Idioma español
            events: "",
            buttonText: {
                today: 'Hoy',
            }
        });
        calendar.render();
    });
</script>

<script>

    $('#suscripcion_id').on('change', function () {
        var id = $(this).val();
        if (id) {
            $.ajax({
                url: "{{ url('/admin/asistencias/suscripcion') }}/" + id,
                type: 'GET',
                success: function (data) {
                    $('#info_suscripcion').html(data);
                },
                error: function () {
                    $('#info_suscripcion').html('<p>Error al cargar la informacion</p>');
                }
            });
        } else {
            alert("Debe seleccionar un Vehiculo");
        }
    });
</script>

<script type="text/javascript">
    let opts = {
        video: document.getElementById('preview'),
        continuous: true,
        mirror: false,
        captureImage: false,
        backgroundScan: false,
        refractoryPeriod: 5000,
        scanPeriod: 5
    };
    let scanners = new Instascan.Scanner(opts);

    scanners.addListener('scan', function (content) {
        document.getElementById('codigo').value = content;
        var form = $('#form_cancel_ticket');
        form.submit();
        Swal.fire({
            icon: "success",
            title: content,
            text: "ASISTENCIA REGISTRADA CORRECTAMENTE",
            showConfirmButton: false,
            timer: 4000
        });
        setTimeout(() => {
            window.location.reload();
        }, 900);
    });

    function iniciarCamara() {
        Instascan.Camera.getCameras().then(function (cameras) {
            if (cameras.length > 0) {
                scanners.start(cameras[cameras.length - 1]);
            } else {
                console.error('No cameras found.');
            }
        }).catch(function (e) {
            console.error(e);
        });
    }

    function apagarCamara() {
        scanners.stop();
    }
</script>

<script>
    function sonido() {
        var audio = document.getElementById('audioScaner');
        audio.play();
    }

    function onScanSuccess(decodedText, decodedResult) {
        sonido();

        // document.getElementById('result').innerHTML = `
        // <h2>Success!</h2>
        // <p>${decodedText}</p>
        // `;
        let id = decodedText;
        //html5QrcodeScanner.clear();
        //document.getElementById('reader').remove();
        $.ajax({
            url: "{{ route('admin.asistencias.validar') }}",
            type: 'POST',
            data: {
                _methode: "POST",
                _token: '{{ csrf_token() }}',
                qr_code: id
            },
            success: function (response) {
                if (response != null && response != '') {
                    console.log(response);
                    $('#nombres').html(response.cliente.nombres);
                    $('#numero_documento').html(response.cliente.numero_documento);
                    $('#foto_estudiante').attr('src', response.foto_url).show();
                    $('#nombre_plan').html(response.tarifa.nombre);
                    $('#fecha_inicio').html(response.fecha_inicio);
                    $('#fecha_final').html(response.fecha_final);
                    $('#hora_ingreso').html(response.hora_ingreso);
                    $('#hora_salida').html(response.tipoestado);
                    $('#dias_restantes').html(response.dias_restantes + ' dias restantes');
                    $('#fecha_asistencia').html(response.fecha_asistencia);
                    $('#datos_asistencias').css('display', 'block');
                    Swal.fire({
                        icon: "success",
                        title: id,
                        text: "ASISTENCIA REGISTRADA CORRECTAMENTE",
                    }).then((result) => {
                        if (result.isConfirmed) {

                        }
                    });

                }
            },
            error: function (error) {
                Swal.fire({
                    icon: "error",
                    title: "ERROR",
                    text: error.responseJSON.message,
                    showConfirmButton: false,
                    timer: 4000,
                });
                
            }

        });

    }

    function onScanFailure(error) {
        // handle scan failure, usually better to ignore and keep scanning.
        // for example:
        // console.warn(`Code scan error = ${error}`);
    }

    let html5QrcodeScanner = new Html5QrcodeScanner(
        "reader",
        { fps: 20, qrbox: { width: 250, height: 250 }, rememberLastUsedCamera: false },
            /* verbose= */ false);
    html5QrcodeScanner.render(onScanSuccess, onScanFailure);
</script>

@stop