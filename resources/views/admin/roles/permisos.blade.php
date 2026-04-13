@extends('adminlte::page')


@section('content_header')
<div class="container-fluid">
    <div class="row mb-2 mx-2">
        <div class="col-sm-6">
            <h3 class="m-0"><b>PERMISOS PARA EL ROL - {{ $rol->name }}</b></h3>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}"><b>INICIO</b></a></li>
                <li class="breadcrumb-item"><a href="{{ url('/admin/roles') }}"><b>ROLES</b></a></li>
                <li class="breadcrumb-item active"><b>PERMISOS</b></li>
            </ol>
        </div>
    </div>
</div>
<hr>
@stop

@section('content')
<div class="row mx-2">
    <div class="col-md-12">
        <div class="card card-outline card-warning shadow">
            <div class="card-header">
                <h3 class="card-title"><b>PERMISOS REGISTRADOS</b></h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i> 
                    </button>
                </div>
            </div>
            <div class="card-body">
                <form action="{{url('/admin/roles/asignar', $rol->id)}}" method="post">
                    @csrf
                    <div class="row">
                        <div class="col-md-12">
                            <div class="row">
                               @foreach ($permisos as $modulo => $grupoPermisos)
                                    <div class="col-md-3">
                                        <h5><b>{{ $modulo }}</b></h5>
                                        @foreach ($grupoPermisos as $permiso)
                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input" id="customSwitch1{{ $permiso->id }}" name="permisos[]" value="{{ $permiso->id }}"
                                                    {{ $rol->hasPermissionTo($permiso->name) ? 'checked' : '' }} >
                                                <label for="customSwitch1{{ $permiso->id }}" class="form-check-label">{{ $permiso->name }}</label>
                                            </div>
                                        @endforeach
                                        <br>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <a href="{{ url('/admin/roles') }}" class="btn btn-secondary mr-1 elevation-1 text-uppercase"><i class="fas fa-ban mr-2"></i><b>Cancelar</b></a>
                                <button class="btn btn-warning elevation-1 text-uppercase" type="submit"><i class="fas fa-pencil-alt mr-2"></i><b>Actualizar</b></button>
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
<style>
    .form-check-input {
        accent-color: #ffc107;
    }

    .form-check-input {
        border-color: #ffc107 !important;
    }

    .form-check-input:checked {
        background-color: #ffc107 !important;
        border-color: #ffc107 !important;
    }

    .form-check-input:focus {
        border-color: #ffc107 !important;
        box-shadow: 0 0 0 0.25rem rgba(255, 193, 7, 0.25) !important;
    }
</style>
@stop

@section('js')

@stop