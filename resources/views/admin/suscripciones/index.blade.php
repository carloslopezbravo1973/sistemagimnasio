@extends('adminlte::page')


@section('content_header')
<div class="container-fluid">
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1 class="m-0"><b>MODULO SUSCRIPCIONES</b></h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}"><b>INICIO</b></a></li>
                <li class="breadcrumb-item"><a href="{{ url('/admin/suscripciones') }}"><b>SUSCRIPCIONES</b></a></li>
                <li class="breadcrumb-item active"><b>MODULO SUSCRIPCIONES</b></li>
            </ol>
        </div>
    </div>
</div>
<hr>
@stop

@section('content')
<br>
<div class="row">
    <div class="col-md-1"></div>
    <div class="col-md-10">
        <div class="card card-outline card-warning shadow">
            <div class="card-header">
                <h3 class="card-title"><b>SUSCRIPCIONES REGISTRADAS</b></h3>
                <div class="card-tools">
                    <a href="{{url('/admin/suscripciones/create')}}" class="btn btn-warning mr-2 elevation-1 text-uppercase"><i class="fas fa-save mr-2"></i><b>Registrar Suscripcion</b></a>
                </div>
            </div>
            <div class="card-body">
                <table id="example1" class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th style="text-align: center;">Nro.</th>
                            <th style="text-align: center;">CLIENTE</th>
                            <th>PLAN</th>
                            <th>PROMOCION</th>
                            <th style="text-align: center;">FECHA INICIO</th>
                            <th style="text-align: center;">FECHA VENCIMIENTO</th>
                            <th style="text-align: center;">ESTADO</th>
                            <th style="text-align: center;">ACCIONES</th>
                        </tr>
                    </thead>
                    <tbody>
                         @foreach ($suscripciones as $suscripcion)
                            <tr>
                                <td style="text-align: center;">{{ $loop->iteration }}</td>
                                <td>{{ $suscripcion->cliente->nombres }}</td>
                                <td>
                                    {{ $suscripcion->tarifa->nombre }} <br>
                                    <small><b>{{ $suscripcion->tarifa->cantidad }} - {{ $suscripcion->tarifa->tipo }}</b></small>
                                </td>
                                <td>
                                    @if ($suscripcion->promocion_id)
                                        {{ $suscripcion->promocion->nombre }} <br>
                                        <small><b>{{ $suscripcion->promocion->precio }} {{ $ajuste->divisa }} - de promocion</b></small>
                                    @else
                                        <span class="badge badge-secondary p-2 elevation-1">SIN PROMOCION</span>
                                    @endif
                                <td style="text-align: center;">{{ \Carbon\Carbon::parse($suscripcion->fecha_inicio)->format('d-m-Y') }}</td>
                                @php
                                    $fecha_estado = \Carbon\Carbon::now();
                                    $poco = \Carbon\Carbon::parse($suscripcion->fecha_final); 
                                @endphp
                                <td style="text-align: center; color: {{ $fecha_estado->greaterThan($poco) ? 'red' : 'green' }};">
                                    {{ \Carbon\Carbon::parse($suscripcion->fecha_final)->format('d-m-Y') }} <br>
                                    <small><b>{{ $fecha_estado->greaterThan($poco) ? 'VENCIDA' : 'VIGENTE' }}</b></small>
                                </td>
                                <td style="text-align: center;">
                                    @if ($suscripcion->estado == '1')
                                        <span class="badge badge-success p-2 elevation-1">ACTIVO</span>
                                    @else
                                        <span class="badge badge-danger p-2 elevation-1">INACTIVO</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center" style="gap: 6px;">
                                        @if (!$fecha_estado->lessThanOrEqualTo($poco) && $suscripcion->estado == '1')
                                            <a href="{{url('admin/suscripciones/' . $suscripcion->id . '/edit')}}" class="btn btn-success elevation-1 text-uppercase"><i class="fas fa-pencil-alt mr-2"></i>editar</a>
                                        @else
                                            <form action="{{url('/admin/suscripciones', $suscripcion->id)}}" method="post"
                                                id="miFormulario{{$suscripcion->id}}" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger elevation-1 text-uppercase"
                                                    onclick="preguntar{{$suscripcion->id}}(event)"><i
                                                        class="fas fa-trash-alt mr-2"></i>Eliminar</button>
                                            </form>
                                            <script>
                                                function preguntar{{$suscripcion->id}}(event) {
                                                    event.preventDefault();
                                                    Swal.fire({
                                                        title: 'ELIMINAR SUSCRIPCION ?',
                                                        icon: 'question',
                                                        showDenyButton: true,
                                                        confirmButtonText: 'Eliminar',
                                                        confirmButtonColor: '#a5161d',
                                                        denyButtonColor: '#3f6791',
                                                        denyButtonText: 'Cancelar',
                                                    }).then((result) => {
                                                        if (result.isConfirmed) {
                                                            document.getElementById('miFormulario{{$suscripcion->id}}').submit();
                                                        }
                                                    });
                                                }
                                            </script>
                                        @endif
                                            
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
<link rel="stylesheet" href="{{asset('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css')}}">
<link rel="stylesheet" href="{{url('plugins/datatables-responsive/css/responsive.bootstrap4.min.css')}}">
<style>
    #example1_wrapper .dt-buttons {
        display: flex;
        gap: 5px;
        margin-bottom: 8px;
        margin-top: 8px;
        margin-left: 6px;
    }

    #example1_wrapper .btn {
        border-radius: 4px;
        padding: 5px 10px;
        font-size: 14px;
        font-weight: bold;
    }

    #example1_wrapper table td {
        vertical-align: middle;
    }

    #example1_wrapper .dataTables_paginate ul li a {
        color: inherit;
        box-shadow: none;
    }

    #example1_wrapper .dataTables_paginate ul li.active a {
        color: black;
        background-color: #ffc107;
        border-color: #ffc107;
        box-shadow: none;
    }
</style>
@stop

@section('js')
<script src="{{url('plugins/datatables-responsive/js/dataTables.responsive.min.js')}}"></script>
<script src="{{url('plugins/datatables-responsive/js/responsive.bootstrap4.min.js')}}"></script>
<script>
    $(function () {
        $("#example1").DataTable({
            "pageLength": 5,
            "language": {
                "emptyTable": "No hay información",
                "info": "Mostrando _START_ a _END_ de _TOTAL_ Suscripciones",
                "infoEmpty": "Mostrando 0 a 0 de 0 Suscripciones",
                "infoFiltered": "(Filtrado de _MAX_ total Suscripciones)",
                "infoPostFix": "",
                "thousands": ",",
                "lengthMenu": "Mostrar _MENU_ Suscripciones",
                "loadingRecords": "Cargando...",
                "processing": "Procesando...",
                "search": "Buscador:",
                "zeroRecords": "Sin resultados encontrados",
                "paginate": {
                    "first": "Primero",
                    "last": "Ultimo",
                    "next": "Siguiente",
                    "previous": "Anterior"
                }
            },
            "responsive": true,
            "lengthChange": true,
            "autoWidth": false,
            buttons: [
                { text: '<i class="far fa-copy"></i>&nbsp;&nbsp; COPIAR', extend: 'copyHtml5', className: 'btn btn-secondary elevation-1' },
                { text: '<i class="far fa-file-pdf"></i>&nbsp;&nbsp; PDF', extend: 'pdfHtml5', className: 'btn btn-danger elevation-1' },
                { text: '<i class="fas fa-file-csv"></i>&nbsp;&nbsp; CSV', extend: 'csvHtml5', className: 'btn btn-info elevation-1' },
                { text: '<i class="far fa-file-excel"></i>&nbsp;&nbsp; EXCEL', extend: 'excelHtml5', className: 'btn btn-success elevation-1' },
                { text: '<i class="fas fa-print"></i>&nbsp;&nbsp; IMPRIMIR', extend: 'print', className: 'btn btn-warning elevation-1' }
            ],
        }).buttons().container().appendTo('#example1_wrapper .row:eq(0)');
    });
</script>
@stop