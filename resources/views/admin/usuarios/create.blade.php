@extends('adminlte::page')


@section('content_header')
<div class="container-fluid">
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1 class="m-0"><b>REGISTRAR USUARIO</b></h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}"><b>INICIO</b></a></li>
                <li class="breadcrumb-item"><a href="{{ url('/admin/usuarios') }}"><b>USUARIOS</b></a></li>
                <li class="breadcrumb-item active"><b>REGISTRAR USUARIO</b></li>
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
                <h3 class="card-title"><b>INGRESAR LOS DATOS</b></h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i> 
                    </button>
                </div>
            </div>
            <div class="card-body">
                <form action="{{url('/admin/usuarios/create')}}" method="post">
                    @csrf
                    <div class="row mb-2">
                        <div class="col-md-12">
                            <h5><i class="fas fa-user mr-3"></i><b>DATOS DEL USUARIO</b></h5>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for=""><b>NOMBRE DEL ROL : </b><b style="color: red;">*</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="far fa-id-card"></i></span>
                                    </div>
                                    <select name="rol" id="" class="form-control" required>
                                        <option value="">Seleccionar un rol...</option>
                                        @foreach ($roles as $role)
                                            @if (!($role->name == 'SUPER ADMIN'))
                                                <option value="{{ $role->name }}" {{ old('rol') == $role->name ? 'selected' : '' }}>{{ $role->name }}</option>
                                            @endif
                                        @endforeach 
                                    </select>
                                </div>
                                @error('rol')
                                    <small style="color:red">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for=""><b>NOMBRES : </b><b style="color: red;">*</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    </div>
                                    <input type="text" class="form-control" name="nombres" id="nombres" value="{{ old('nombres') }}" placeholder="Nombres..." required>
                                </div>
                                @error('nombres')
                                    <small style="color:red">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for=""><b>APELLIDOS : </b><b style="color: red;">*</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    </div>
                                    <input type="text" class="form-control" name="apellidos" id="apellidos" value="{{ old('apellidos') }}" placeholder="Apellidos..." required>
                                </div>
                                @error('apellidos')
                                    <small style="color:red">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for=""><b>CORREO ELECTRONICO : </b><b style="color: red;">*</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    </div>
                                    <input type="email" class="form-control" name="email" id="email" value="{{ old('email') }}" placeholder="Email..." required>
                                </div>
                                @error('email')
                                    <small style="color:red">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for=""><b>TIPO DE DOCUMENTO : </b><b style="color: red;">*</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="far fa-id-card"></i></span>
                                    </div>
                                    <select name="tipo_documento" id="tipo_documento" class="form-control" required>
                                        <option value="">Seleccionar tipo...</option>
                                        <option value="DNI" {{ old('tipo_documento') == 'DNI' ? 'selected' : '' }}>DNI</option>
                                        <option value="PASAPORTE" {{ old('tipo_documento') == 'PASAPORTE' ? 'selected' : '' }}>PASAPORTE</option>
                                        <option value="CI" {{ old('tipo_documento') == 'CI' ? 'selected' : '' }}>CI</option>
                                        <option value="RUC" {{ old('tipo_documento') == 'RUC' ? 'selected' : '' }}>RUC</option>
                                    </select>
                                </div>
                                @error('tipo_documento')
                                    <small style="color:red">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for=""><b>NRO. DE DOCUMENTO : </b><b style="color: red;">*</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="far fa-id-card"></i></span>
                                    </div>
                                    <input type="text" class="form-control" name="numero_documento" id="numero_documento" value="{{ old('numero_documento') }}" placeholder="Numero de documento..." required>
                                </div>
                                @error('numero_documento')
                                    <small style="color:red">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for=""><b>FECHA DE NACIMIENTO : </b><b style="color: red;">*</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="far fa-calendar-alt"></i></span>
                                    </div>
                                    <input type="date" class="form-control" name="fecha_nacimiento" id="fecha_nacimiento" value="{{ old('fecha_nacimiento') }}" required>
                                </div>
                                @error('fecha_nacimiento')
                                    <small style="color:red">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for=""><b>CELULAR : </b><b style="color: red;">*</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-mobile-alt"></i></span>
                                    </div>
                                    <input type="text" class="form-control" name="celular" id="celular" value="{{ old('celular') }}" placeholder="Celular..." required>
                                </div>
                                @error('celular')
                                    <small style="color:red">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for=""><b>GENERO : </b><b style="color: red;">*</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-venus-mars"></i></span>
                                    </div>
                                    <select name="genero" id="" class="form-control" required>
                                        <option value="">Seleccionar genero...</option>
                                        <option value="MASCULINO" {{ old('genero') == 'MASCULINO' ? 'selected' : '' }}>MASCULINO</option>
                                        <option value="FEMENINO" {{ old('genero') == 'FEMENINO' ? 'selected' : '' }}>FEMENINO</option>
                                        <option value="OTRO" {{ old('genero') == 'OTRO' ? 'selected' : '' }}>OTRO</option>
                                    </select>
                                </div>
                                @error('genero')
                                    <small style="color:red">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-9">
                            <div class="form-group">
                                <label for=""><b>DIRECCION : </b><b style="color: red;">*</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                    </div>
                                    <input type="text" class="form-control" name="direccion" id="direccion" value="{{ old('direccion') }}" placeholder="Direccion..." required>
                                </div>
                                @error('direccion')
                                    <small style="color:red">{{$message}}</small>
                                @enderror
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
                                <label for=""><b>NOMBRES DEL CONTACTO : </b><b style="color: red;">*</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user-friends"></i></span>
                                    </div>
                                    <input type="text" class="form-control" name="contacto_nombre" id="contacto_nombre" value="{{ old('contacto_nombre') }}" placeholder="Nombre del contacto..." required>
                                </div>
                                @error('contacto_nombre')
                                    <small style="color:red">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for=""><b>TELEFONO DEL CONTACTO : </b><b style="color: red;">*</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-phone-alt"></i></span>
                                    </div>
                                    <input type="text" class="form-control" name="contacto_telefono" id="contacto_telefono" value="{{ old('contacto_telefono') }}" placeholder="Telefono del contacto..." required>
                                </div>
                                @error('contacto_telefono')
                                    <small style="color:red">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for=""><b>PARENTESCO DEL CONTACTO : </b><b style="color: red;">*</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user-friends"></i></span>
                                    </div>
                                    <input type="text" class="form-control" name="contacto_parentesco" id="contacto_parentesco" value="{{ old('contacto_parentesco') }}" placeholder="Parentesco del contacto..." required>
                                </div>
                                @error('contacto_parentesco')
                                    <small style="color:red">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <a href="{{ url('/admin/usuarios') }}" class="btn btn-secondary mr-1 elevation-1 text-uppercase"><i class="fas fa-ban mr-2"></i><b>Cancelar</b></a>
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

@stop

@section('js')

@stop