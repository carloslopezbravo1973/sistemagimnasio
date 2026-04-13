@extends('adminlte::page')


@section('content_header')
<div class="container-fluid">
    <div class="row mb-2 mx-2">
        <div class="col-sm-6">
            <h1 class="m-0"><b>MODULO USUARIOS</b></h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}"><b>INICIO</b></a></li>
                <li class="breadcrumb-item"><a href="{{ url('/admin/usuarios') }}"><b>USUARIOS</b></a></li>
                <li class="breadcrumb-item active"><b>MODULO USUARIOS</b></li>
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
                <h3 class="card-title"><b>USUARIOS REGISTRADOS</b></h3>
                <div class="card-tools">
                    <a href="{{url('/admin/usuarios/create')}}" class="btn btn-warning mr-2 elevation-1 text-uppercase"><i
                            class="fas fa-save mr-2"></i><b>Registrar Usuario</b></a>
                </div>
            </div>
            <div class="card-body">
                <table id="example1" class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th style="text-align: center;">Nro.</th>
                            <th>ROL DEL USUARIO</th>
                            <th>NOMBRES</th>
                            <th>APELLIDOS</th>
                            <th>TIPO DOCUMENTO</th>
                            <th>NRO. DOCUMENTO</th>
                            <th>CELULAR</th>
                            <th style="text-align: center;">ESTADO</th>
                            <th style="text-align: center;">ACCIONES</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($usuarios as $usuario)
                            <tr>
                                <td style="text-align: center;">{{ $loop->iteration }}</td>
                                <td>{{ $usuario->roles->pluck('name')->implode(', ') }}</td>
                                <td>{{ $usuario->nombres }}</td>
                                <td>{{ $usuario->apellidos }}</td>
                                <td>{{ $usuario->tipo_documento }}</td>
                                <td>{{ $usuario->numero_documento }}</td>
                                <td>{{ $usuario->celular }}</td>
                                <td style="text-align: center;">
                                    @if ($usuario->estado == '1')
                                        <span class="badge badge-success p-2 elevation-1">ACTIVO</span>
                                    @else
                                        <span class="badge badge-danger p-2 elevation-1">INACTIVO</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center" style="gap: 6px;">
                                        @if (!$usuario->deleted_at)
                                            <a href="{{url('admin/usuarios/' . $usuario->id . '/edit')}}"
                                                class="btn btn-success elevation-1 text-uppercase" type="button"><i class="fas fa-pencil-alt mr-1"></i>Editar</a>
                                            <a href="{{url('admin/usuarios/show/' . $usuario->id)}}" class="btn btn-info elevation-1 text-uppercase" type="button"><i
                                                    class="fas fa-eye mr-1"></i>Ver</a>
                                            <form action="{{url('/admin/usuarios', $usuario->id)}}" method="post"
                                                id="miFormulario{{$usuario->id}}" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger elevation-1 text-uppercase"
                                                    onclick="preguntar{{$usuario->id}}(event)"><i
                                                        class="fas fa-trash-alt mr-1"></i>Eliminar</button>
                                            </form>
                                            <script>
                                                function preguntar{{$usuario->id}}(event) {
                                                    event.preventDefault();
                                                    Swal.fire({
                                                        title: 'ELIMINAR USUARIO ?',
                                                        icon: 'question',
                                                        showDenyButton: true,
                                                        confirmButtonText: 'Eliminar',
                                                        confirmButtonColor: '#a5161d',
                                                        denyButtonColor: '#3f6791',
                                                        denyButtonText: 'Cancelar',
                                                    }).then((result) => {
                                                        if (result.isConfirmed) {
                                                            document.getElementById('miFormulario{{$usuario->id}}').submit();
                                                        }
                                                    });
                                                }
                                            </script> 
                                        @else
                                            <form action="{{url('/admin/usuarios/'. $usuario->id. '/restaurar')}}" method="post"
                                            id="miFormulario{{$usuario->id}}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-warning elevation-1" onclick="preguntar{{$usuario->id}}(event)"><i
                                                        class="fas fa-undo-alt mr-1"></i>Restaurar Usuario</button>
                                            </form>
                                            <script>
                                                function preguntar{{$usuario->id}}(event) {
                                                    event.preventDefault();
                                                    Swal.fire({
                                                        title: 'RESTAURAR USUARIO ?',
                                                        icon: 'question',
                                                        showDenyButton: true,
                                                        confirmButtonText: 'Restaurar',
                                                        confirmButtonColor: '#009b74',
                                                        denyButtonColor: '#3f6791',
                                                        denyButtonText: 'Cancelar',
                                                    }).then((result) => {
                                                        if (result.isConfirmed) {
                                                            document.getElementById('miFormulario{{$usuario->id}}').submit();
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
<link rel="stylesheet" href="{{asset('plugins/datatables-responsive/css/responsive.bootstrap4.min.css')}}">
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
<script src="{{asset('plugins/datatables-responsive/js/dataTables.responsive.min.js')}}"></script>
<script src="{{asset('plugins/datatables-responsive/js/responsive.bootstrap4.min.js')}}"></script>
<script>
    $(function () {
        $("#example1").DataTable({
            "pageLength": 5,
            "language": {
                "emptyTable": "No hay información",
                "info": "Mostrando _START_ a _END_ de _TOTAL_ Usuarios",
                "infoEmpty": "Mostrando 0 a 0 de 0 Usuarios",
                "infoFiltered": "(Filtrado de _MAX_ total Usuarios)",
                "infoPostFix": "",
                "thousands": ",",
                "lengthMenu": "Mostrar _MENU_ Usuarios",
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