@extends('adminlte::page')


@section('content_header')
<div class="container-fluid">
    <div class="row mb-2 mx-2">
        <div class="col-sm-6">
            <h1 class="m-0"><b>MI PERFIL</b></h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}"><b>INICIO</b></a></li>
                <li class="breadcrumb-item active"><b>MI PERFIL</b></li>
            </ol>
        </div>
    </div>
</div>
<hr>
@stop

@section('content')
<form action="{{url('/perfil/update')}}" method="post" enctype="multipart/form-data">
    @csrf
    <input type="text" name="id" value="{{ $usuario->id }}" hidden>
    <div class="row mx-3">
        <div class="col-md-12">
            <div class="card card-outline card-warning shadow">
                <div class="card-header">
                    <h3 class="card-title"><b>INFORMACION PERSONAL</b></h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8"> 
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for=""><b>NOMBRE DEL ROL :</b></label>
                                        <div class="input-group mb-1">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i
                                                        class="far fa-id-card"></i></span>
                                            </div>
                                            <select name="rol" id="" class="form-control" disabled>
                                                
                                                @foreach ($roles as $role)
                                                    @if (!($role->name == 'SUPER ADMIN'))
                                                        <option value="{{ $role->name }}" {{ old('rol', $usuario->roles->pluck('name')->implode(', ')) == $role->name ? 'selected' : '' }}>{{ $role->name }}</option>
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
                                            <input type="text" class="form-control" name="nombres" id="nombres"
                                                value="{{ old('nombres', $usuario->nombres) }}" placeholder="Nombres..."
                                                required>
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
                                            <input type="text" class="form-control" name="apellidos" id="apellidos"
                                                value="{{ old('apellidos', $usuario->apellidos) }}"
                                                placeholder="Apellidos..." required>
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
                                                <span class="input-group-text"><i
                                                        class="fas fa-envelope"></i></span>
                                            </div>
                                            <input type="email" class="form-control" name="email" id=""
                                                value="{{ old('email', $usuario->email) }}" placeholder="Email..."
                                                required>
                                        </div>
                                        @error('email')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for=""><b>TIPO DE DOCUMENTO : </b><b style="color: red;">*</b></label>
                                        <div class="input-group mb-1">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i
                                                        class="far fa-id-card"></i></span>
                                            </div>
                                            <select name="tipo_documento" id="tipo_documento" class="form-control"
                                                required>
                                                <option value="">Seleccionar tipo...</option>
                                                <option value="DNI" {{ old('tipo_documento', $usuario->tipo_documento) == 'DNI' ? 'selected' : '' }}>DNI</option>
                                                <option value="PASAPORTE" {{ old('tipo_documento', $usuario->tipo_documento) == 'PASAPORTE' ? 'selected' : '' }}>
                                                    PASAPORTE</option>
                                                <option value="CI" {{ old('tipo_documento', $usuario->tipo_documento) == 'CI' ? 'selected' : '' }}>CI</option>
                                                <option value="RUC" {{ old('tipo_documento', $usuario->tipo_documento) == 'RUC' ? 'selected' : '' }}>RUC</option>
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
                                                <span class="input-group-text"><i
                                                        class="far fa-id-card"></i></span>
                                            </div>
                                            <input type="text" class="form-control" name="numero_documento"
                                                id="numero_documento"
                                                value="{{ old('numero_documento', $usuario->numero_documento) }}"
                                                placeholder="Numero de documento..." required>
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
                                                <span class="input-group-text"><i
                                                        class="far fa-calendar-alt"></i></span>
                                            </div>
                                            <input type="date" class="form-control" name="fecha_nacimiento"
                                                id="fecha_nacimiento"
                                                value="{{ old('fecha_nacimiento', $usuario->fecha_nacimiento) }}"
                                                required>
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
                                                <span class="input-group-text"><i
                                                        class="fas fa-mobile-alt"></i></span>
                                            </div>
                                            <input type="text" class="form-control" name="celular" id="celular"
                                                value="{{ old('celular', $usuario->celular) }}" placeholder="Celular..."
                                                required>
                                        </div>
                                        @error('celular')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for=""><b>GENERO : </b><b style="color: red;">*</b></label>
                                        <div class="input-group mb-1">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i
                                                        class="fas fa-venus-mars"></i></span>
                                            </div>
                                            <select name="genero" id="" class="form-control" required>
                                                <option value="">Seleccionar genero...</option>
                                                <option value="MASCULINO" {{ old('genero', $usuario->genero) == 'MASCULINO' ? 'selected' : '' }}>MASCULINO
                                                </option>
                                                <option value="FEMENINO" {{ old('genero', $usuario->genero) == 'FEMENINO' ? 'selected' : '' }}>FEMENINO</option>
                                                <option value="OTRO" {{ old('genero', $usuario->genero) == 'OTRO' ? 'selected' : '' }}>OTRO</option>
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
                                                <span class="input-group-text"><i
                                                        class="fas fa-map-marker-alt"></i></span>
                                            </div>
                                            <input type="text" class="form-control" name="direccion" id="direccion"
                                                value="{{ old('direccion', $usuario->direccion) }}"
                                                placeholder="Direccion..." required>
                                        </div>
                                        @error('direccion')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for=""><b>FOTOGRAFIA :</b></label>
                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-image"></i></span>
                                            </div>
                                            <input type="file" class="form-control" name="foto" id="foto"
                                                onchange="mostrarImagen(event)" accept="image/*">
                                        </div>
                                        <center>
                                            @if ($usuario->foto)
                                                <img id="prewiew1" src="{{ asset('storage/usuarios/' . $usuario->foto) }}"
                                                    alt="foto" class="img-circle"
                                                    style="max-width: 170px; height: auto; margin-top: 5px;">
                                            @else
                                                <img id="prewiew1" src="{{ asset('image/logo_usuario.png') }}" alt="foto"
                                                    class="img-circle"
                                                    style="max-width: 170px; height: auto; margin-top: 5px;">
                                            @endif
                                        </center>
                                        @error('foto')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                                <script>
                                    const mostrarImagen = e =>
                                        document.getElementById('prewiew1').src = URL.createObjectURL(e.target.files[0]);
                                </script>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-3 mx-3">
        <div class="col-md-6">
            <div class="card card-outline card-warning shadow">
                <div class="card-header">
                    <h3 class="card-title"><b>DATOS DEL CONTACTO</b></h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for=""><b>NOMBRES : </b><b style="color: red;">*</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user-friends"></i></span>
                                    </div>
                                    <input type="text" class="form-control" name="contacto_nombre" id="contacto_nombre"
                                        value="{{ old('contacto_nombre', $usuario->contacto_nombre) }}"
                                        placeholder="Nombre del contacto..." required>
                                </div>
                                @error('contacto_nombre')
                                    <small style="color:red">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for=""><b>TELEFONO : </b><b style="color: red;">*</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-phone-alt"></i></span>
                                    </div>
                                    <input type="text" class="form-control" name="contacto_telefono"
                                        id="contacto_telefono"
                                        value="{{ old('contacto_telefono', $usuario->contacto_telefono) }}"
                                        placeholder="Telefono del contacto..." required>
                                </div>
                                @error('contacto_telefono')
                                    <small style="color:red">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for=""><b>PARENTESCO : </b><b style="color: red;">*</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user-friends"></i></span>
                                    </div>
                                    <input type="text" class="form-control" name="contacto_parentesco"
                                        id="contacto_parentesco"
                                        value="{{ old('contacto_parentesco', $usuario->contacto_parentesco) }}"
                                        placeholder="Parentesco del contacto..." required>
                                </div>
                                @error('contacto_parentesco')
                                    <small style="color:red">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card card-outline card-warning shadow">
                <div class="card-header">
                    <h3 class="card-title"><b>CAMBIO DE CONTRASEÑA</b></h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for=""><b>CONTRASEÑA ACTUAL :</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-eye" id="togglePassword"></i></span>
                                    </div>
                                    <input type="password" class="form-control" name="password_actual"
                                        id="password_actual" placeholder="Contraseña actual...">
                                </div>
                                @error('password_actual')
                                    <small style="color:red">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for=""><b>NUEVA CONTRASEÑA :</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-eye" id="togglePasswordNuevo"></i></span>
                                    </div>
                                    <input type="password" class="form-control" name="password_nuevo"
                                        id="password_nuevo" placeholder="Nueva contraseña...">
                                </div>
                                @error('password_nuevo')
                                    <small style="color:red">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for=""><b>CONFIRMAR CONTRASEÑA :</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-key"></i></span>
                                    </div>
                                    <input type="password" class="form-control" name="password_confirmacion"
                                        id="password_confirmacion" placeholder="Confirmar nueva contraseña...">
                                </div>
                                @error('password_confirmacion')
                                    <small style="color:red">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-3">
        <div class="col-md-1"></div>
        <div class="col-md-10 text-center">
            <div class="form-group">
                <a href="{{ url('/admin') }}" class="btn btn-secondary mr-2 elevation-2 text-uppercase px-5"><i
                        class="fas fa-ban mr-2"></i><b>Cancelar</b></a>
                <button class="btn btn-warning elevation-2 text-uppercase px-5" type="submit"><i
                        class="fas fa-save mr-2"></i><b>Registrar</b></button>
            </div>
        </div>
    </div>
</form>
@stop

@section('css')

@stop

@section('js')

<script>
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password_actual');

    togglePassword.addEventListener('click', function () {
        // Alternar el tipo de entrada
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);

        // Alternar el icono (ojo abierto / ojo con barra)
        this.classList.toggle('fa-eye-slash');
    });
</script>

<script>
    const togglePasswordNuevo = document.querySelector('#togglePasswordNuevo');
    const password_nuevo = document.querySelector('#password_nuevo');

    togglePasswordNuevo.addEventListener('click', function () {
        // Alternar el tipo de entrada
        const type = password_nuevo.getAttribute('type') === 'password' ? 'text' : 'password';
        password_nuevo.setAttribute('type', type);

        // Alternar el icono (ojo abierto / ojo con barra)
        this.classList.toggle('fa-eye-slash');
    });
</script>

@stop