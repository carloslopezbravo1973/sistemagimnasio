@extends('adminlte::page')


@section('content_header')
<div class="container-fluid">
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1 class="m-0"><b>EDITAR CLIENTE</b></h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}"><b>INICIO</b></a></li>
                <li class="breadcrumb-item"><a href="{{ url('/admin/clientes') }}"><b>CLIENTES</b></a></li>
                <li class="breadcrumb-item active"><b>EDITAR CLIENTE</b></li>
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
        <div class="card card-outline card-success shadow">
            <div class="card-header">
                <h3 class="card-title"><b>INGRESAR LOS DATOS</b></h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i> 
                    </button>
                </div>
            </div>
            <div class="card-body">
                <form action="{{url('/admin/clientes', $cliente->id)}}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for=""><b>NOMBRE COMPLETO : </b><b style="color: red;">*</b></label>
                                        <div class="input-group mb-1">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                            </div>
                                            <input type="text" class="form-control" name="nombres" value="{{old('nombres', $cliente->nombres)}}" required>
                                        </div>
                                        @error('nombres')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for=""><b>CORREO ELECTRONICO : </b><b style="color: red;">*</b></label>
                                        <div class="input-group mb-1">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                            </div>
                                            <input type="email" class="form-control" name="email" value="{{old('email', $cliente->email)}}" required>
                                        </div>
                                        @error('email')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for=""><b>NUMERO DE DOCUMENTO : </b><b style="color: red;">*</b></label>
                                        <div class="input-group mb-1">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="far fa-id-card"></i></span>
                                            </div>
                                            <input type="text" class="form-control" name="numero_documento" value="{{old('numero_documento', $cliente->numero_documento)}}" required>
                                        </div>
                                        @error('numero_documento')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for=""><b>CELULAR : </b><b style="color: red;">*</b></label>
                                        <div class="input-group mb-1">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-mobile-alt"></i></span>
                                            </div>
                                            <input type="text" class="form-control" name="celular" value="{{old('celular', $cliente->celular)}}" required>
                                        </div>
                                        @error('celular')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for=""><b>GENERO : </b><b style="color: red;">*</b></label>
                                        <div class="input-group mb-1">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-venus-mars"></i></span>
                                            </div>
                                            <select name="genero" id="" class="form-control" required>
                                                <option value="">Seleccionar genero...</option>
                                                <option value="MASCULINO" {{ old('genero', $cliente->genero) == 'MASCULINO' ? 'selected' : '' }}>MASCULINO</option>
                                                <option value="FEMENINO" {{ old('genero', $cliente->genero) == 'FEMENINO' ? 'selected' : '' }}>FEMENINO</option>
                                                <option value="OTRO" {{ old('genero', $cliente->genero) == 'OTRO' ? 'selected' : '' }}>OTRO</option>
                                            </select>
                                        </div>
                                        @error('genero')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for=""><b>ESTADO : </b></label>
                                        <div class="input-group mb-1">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-th-large"></i></span>
                                            </div>
                                            <select name="estado" id="" class="form-control" required>
                                                <option value="">Seleccionar estado...</option>
                                                 <option value="ACTIVO" {{ old('estado', $cliente->estado) == 'ACTIVO' ? 'selected' : '' }}>ACTIVO</option>
                                                <option value="INACTIVO" {{ old('estado', $cliente->estado) == 'INACTIVO' ? 'selected' : '' }}>INACTIVO</option>
                                            </select>
                                        </div>
                                        @error('estado')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for=""><b>CODIGO QR : </b></label>
                                        <div class="input-group mb-1">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-qrcode"></i></span>
                                            </div>
                                            <input type="text" class="form-control" name="codigo_qr" value="{{old('codigo_qr', $cliente->codigo_qr ?? '')}}" readonly>
                                        </div>
                                        @error('codigo_qr')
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
                                            <input type="file" class="form-control" name="foto" id="foto" onchange="mostrarImagen(event)" accept="image/*">
                                        </div>
                                        <center>
                                            @if ($cliente->foto)
                                                <img id="prewiew1" src="{{ asset('storage/clientes/' . $cliente->foto) }}" alt="foto" class="img-circle foto_cliente">
                                            @else
                                                <img id="prewiew1" src="{{ asset('image/logo_usuario.png') }}" alt="foto" class="img-circle" style="max-width: 170px; height: auto; margin-top: 5px;">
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
                    
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <a href="{{ url('/admin/clientes') }}" class="btn btn-secondary mr-1 elevation-1 text-uppercase"><i class="fas fa-ban mr-2"></i><b>Cancelar</b></a>
                                <button class="btn btn-success elevation-1 text-uppercase" type="submit"><i class="fas fa-pencil-alt mr-2"></i><b>actualizar</b></button>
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
    .foto_cliente {
        width: 180px;
        height: 180px;
        object-fit: cover;
        margin-top: 5px;
    }
</style>
@stop

@section('js')

@stop