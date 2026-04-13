@extends('adminlte::page')


@section('content_header')
<div class="container-fluid">
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1 class="m-0"><b>DATOS DEL USUARIO</b></h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}"><b>INICIO</b></a></li>
                <li class="breadcrumb-item"><a href="{{ url('/admin/usuarios') }}"><b>USUARIOS</b></a></li>
                <li class="breadcrumb-item active"><b>DATOS DEL USUARIO</b></li>
            </ol>
        </div>
    </div>
</div>
<hr>
@stop

@section('content') 
<br>
<div class="row mx-3">
    <div class="col-md-9">
        <div class="card card-outline card-info shadow">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-list mr-3"></i><b>DATOS REGISTRADOS</b></h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i> 
                    </button>
                </div>
            </div>
            <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-md-12">
                            <h5><i class="fas fa-user mr-3"></i><b>DATOS DEL USUARIO</b></h5>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for=""><b>NOMBRE DEL ROL :</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="far fa-id-card"></i></span>
                                    </div>
                                    <input type="text" class="form-control" value="{{ $usuario->roles->pluck('name')->implode(', ') }}" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for=""><b>NOMBRES :</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    </div>
                                    <input type="text" class="form-control" name="nombres" id="nombres" value="{{ $usuario->nombres }}" placeholder="Nombres..." readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for=""><b>APELLIDOS :</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    </div>
                                    <input type="text" class="form-control" name="apellidos" id="apellidos" value="{{ $usuario->apellidos }}" placeholder="Apellidos..." readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for=""><b>CORREO ELECTRONICO :</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    </div>
                                    <input type="email" class="form-control" name="email" id="email" value="{{ $usuario->email }}" placeholder="Email..." readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for=""><b>TIPO DE DOCUMENTO :</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="far fa-id-card"></i></span>
                                    </div>
                                    <input type="text" class="form-control" value="{{ $usuario->tipo_documento}}" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for=""><b>NRO. DE DOCUMENTO :</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="far fa-id-card"></i></span>
                                    </div>
                                    <input type="text" class="form-control" name="numero_documento" id="numero_documento" value="{{ $usuario->numero_documento }}" placeholder="Numero de documento..." readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for=""><b>FECHA DE NACIMIENTO :</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="far fa-calendar-alt"></i></span>
                                    </div>
                                    <input type="date" class="form-control" name="fecha_nacimiento" id="fecha_nacimiento" value="{{ $usuario->fecha_nacimiento }}" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for=""><b>CELULAR : </b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-mobile-alt"></i></span>
                                    </div>
                                    <input type="text" class="form-control" name="celular" id="celular" value="{{ $usuario->celular }}" placeholder="Celular..." readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for=""><b>GENERO :</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-venus-mars"></i></span>
                                    </div>
                                    <input type="text" class="form-control" value="{{ $usuario->genero}}" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-9">
                            <div class="form-group">
                                <label for=""><b>DIRECCION :</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                    </div>
                                    <input type="text" class="form-control" name="direccion" id="direccion" value="{{ $usuario->direccion }}" placeholder="Direccion..." readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-4 mb-2">
                        <div class="col-md-12">
                            <h5><i class="fas fa-user-friends mr-3"></i><b>DATOS DEL CONTACTO</b></h5>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for=""><b>NOMBRES DEL CONTACTO :</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user-friends"></i></span>
                                    </div>
                                    <input type="text" class="form-control" name="contacto_nombre" id="contacto_nombre" value="{{ $usuario->contacto_nombre }}" placeholder="Nombre del contacto..." readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for=""><b>TELEFONO DEL CONTACTO :</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-phone-alt"></i></span>
                                    </div>
                                    <input type="text" class="form-control" name="contacto_telefono" id="contacto_telefono" value="{{ $usuario->contacto_telefono }}" placeholder="Telefono del contacto..." readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for=""><b>PARENTESCO DEL CONTACTO :</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user-friends"></i></span>
                                    </div>
                                    <input type="text" class="form-control" name="contacto_parentesco" id="contacto_parentesco" value="{{ $usuario->contacto_parentesco }}" placeholder="Parentesco del contacto..." readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <a href="{{ url('/admin/usuarios') }}" class="btn btn-secondary mr-1 elevation-1 text-uppercase"><i class="fas fa-arrow-left mr-2"></i><b>Volver</b></a>
                            </div>
                        </div>
                    </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-outline card-info shadow">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-user mr-3"></i><b>PERFIL DEL USUARIO</b></h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i> 
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-12">
                        @if ($usuario->foto)
                            <img src="{{ asset('storage/usuarios/' . $usuario->foto) }}" alt="foto" class="profile-user-img img-fluid img-circle">
                        @else
                            <img src="{{ asset('image/logo_usuario.png') }}" alt="foto" class="profile-user-img img-fluid img-circle">
                        @endif

                        <h3 class="profile-username mb-3"><b>{{ $usuario->name }}</b></h3>

                        <button class="btn btn-warning elevation-1" style="pointer-events: none;"><b>{{ $usuario->roles->pluck('name')->implode(', ') }}</b></button>

                        <hr>

                        @if ($usuario->estado == '1')
                            <button class="btn btn-success elevation-1" style="pointer-events: none;"><b>ACTIVO</b></button>
                        @else
                            <button class="btn btn-danger elevation-1" style="pointer-events: none;"><b>INACTIVO</b></button>
                        @endif

                        <br>
                        <br>

                        <small><b>Fecha y Hora de Creacion <br> {{ $usuario->created_at }}</b></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')

@stop

@section('js')

@stop