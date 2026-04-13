@extends('adminlte::page')


@section('content_header')
<div class="container-fluid">
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1 class="m-0"><b>REGISTRAR SUSCRIPCION</b></h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}"><b>INICIO</b></a></li>
                <li class="breadcrumb-item"><a href="{{ url('/admin/suscripciones') }}"><b>SUSCRIPCIONES</b></a></li>
                <li class="breadcrumb-item active"><b>REGISTRAR SUSCRIPCION</b></li>
            </ol>
        </div>
    </div>
</div>
<hr>
@stop

@section('content')
<br>
<div class="row">
    <div class="col-md-2"></div>
    <div class="col-md-8">
        <div class="card card-outline card-warning shadow">
            <div class="card-header">
                <h3 class="card-title"><b>INGRESAR LOS DATOS</b></h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i> 
                    </button>
                </div>
            </div>
            <div class="card-body">
                <form action="{{url('/admin/suscripciones/create')}}" method="post">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for=""><b>CLIENTES : </b><b style="color: red;">*</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-user"></i></span>
                                    </div>
                                    <select name="cliente_id" id="cliente_id" class="form-control select2" required>
                                        <option value="">Seleccionar cliente...</option>
                                        @foreach ($clientes as $cliente)
                                            @if (!($cliente->estado == 'INACTIVO'))
                                                <option value="{{ $cliente->id }}">
                                                    N.Do - {{ $cliente->numero_documento }} - {{ $cliente->nombres }}
                                                </option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                @error('cliente_id')
                                    <small style="color:red">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for=""><b>FECHA DE INICIO : </b><b style="color: red;">*</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="far fa-calendar-check"></i></span>
                                    </div>
                                    <input type="date" class="form-control" name="fecha_inicio" value="{{ date('Y-m-d', strtotime(now())) }}" required>
                                </div>
                                @error('fecha_inicio')
                                    <small style="color:red">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for=""><b>PLANES : </b><b style="color: red;">*</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-th-large"></i></span>
                                    </div>
                                    <select name="tarifa_id" id="buscar_promocion" class="form-control" required>
                                        <option value="">Seleccionar tarifa...</option>
                                        @foreach ($tarifas as $tarifa)
                                            <option value="{{ $tarifa->id }}">{{ $tarifa->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('tarifa_id')
                                    <small style="color:red">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div id="datos_estudiante" style="display: none">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">NOMBRE</label>
                                    <p id="nombre"></p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">PROMOCION</label>
                                    <p id="nombre_promocion"></p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">PRECIO DEL PLAN</label>
                                    <p id="costo"></p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">DURACION</label>
                                    <p id="cantidad"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for=""><b>PROMOCIONES : Opcional</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-sitemap"></i></span>
                                    </div>
                                    <select name="promocion_id" id="suscripcion_id" class="form-control">
                                        <option value="">Seleccionar promocion...</option>
                                        @foreach ($promociones as $promocion)
                                            @if (!($promocion->estado == '0'))
                                             <option value="{{ $promocion->id }}">
                                                {{ $promocion->nombre }} - {{ $ajuste->divisa }} {{ $promocion->precio }} precio promocion
                                            </option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                @error('promocion_id')
                                    <small style="color:red">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div id="info_promocion"></div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <a href="{{ url('/admin/suscripciones') }}" class="btn btn-secondary mr-1 elevation-1 text-uppercase"><i class="fas fa-ban mr-2"></i><b>Cancelar</b></a>
                                <button class="btn btn-warning elevation-1 text-uppercase" type="submit"><i class="fas fa-save mr-2"></i><b>Registrar</b></button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" integrity="sha512-nMNlpuaDPrqlEls3IX/Q56H36qvBASwb3ipuo3MxeWbsQB1881ox0cRv7UPTgBlriqoynt35KjEwgGUeUXIPnw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<style>
    .select2-container .select2-selection--single {
        height: 38px !important;
    }
</style>
@stop

@section('js') 

<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<script>
    $('.select2').select2({});
</script>

{{-- <script>
    $(document).ready(function (){

        $('#buscar_promocion').on('change', function(){

            var promocionId = $(this).val();
            var selectTarifa = $('#select_tarifas');

            if (promocionId) {
                $.ajax({
                    type: "GET",
                    url: "{{ url('/admin/suscripciones/buscar_datos/') }}" + '/' + promocionId,
                    dataType: 'json',
                    success: function(data){
                        selectTarifa.empty();
                        selectTarifa.append('<option value="">Seleccionar tarifa...</option>');

                        $.each(data, function(key, value){
                            selectTarifa.append('<option value="' + value.id + '">' + value.nombre + '</option>');
                        });

                        selectTarifa.trigger('change');
                    }
                });
            } else {
                selectTarifa.empty().append('<option value="">Seleccionar tarifa...</option>');
            }
        });
    });
</script> --}}

<script>
    const selectOriginal = document.getElementById('suscripcion_id');
    const selectDestino = document.getElementById('buscar_promocion');
    // Escuchamos el evento 'change'
    selectOriginal.addEventListener('change', function () {
        selectDestino.value = this.value;
        $('#datos_estudiante').css('display', 'none');
    });
</script>

<script>
    $('#buscar_promocion').on('change', function () {
        var id = $(this).val();

        if (id) {
            $.ajax({
                url: "{{ url('/admin/suscripciones/buscar_grado/') }}" + '/' + id,
                type: "GET",
                success: function(promocion) {
                    $('#nombre').html(promocion.nombre);
                    $('#costo').html(promocion.valor + ' ' + promocion.costo);
                    $('#cantidad').html(promocion.cantidad + '-' + promocion.tipo);
                    $('#tipo').html(promocion.tipo);
                    $('#datos_estudiante').css('display', 'block');
                    if (promocion.estado && promocion.promociones.length > 0) {
                        $('#nombre_promocion').html(promocion.promociones[0].nombre).css('color', 'green');
                    } else {
                        $('#nombre_promocion').html('PROMOCION NO DISPONIBLE').css('color', 'red');
                    }
                },
                error: function () {
                    alert("No se pudo obtener la informacion de la Promocion");
                }
            });
        }
    });
</script>

<script>
    $(document).on('change', '#suscripcion_id', function () {
        var id = $(this).val();
        if (id) {
            $.ajax({
                url: "{{ url('/admin/suscripciones/buscar_promocion') }}/" + id,
                type: 'GET',
                success: function (data) {
                    $('#info_promocion').html(data);
                },
                error: function () {
                    $('#info_promocion').html('<p>Error al cargar la informacion</p>');
                }
            });
        } else {
            alert("Debe seleccionar un Vehiculo");
        }
    });
</script>

@stop