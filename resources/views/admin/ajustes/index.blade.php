@extends('adminlte::page')


@section('content_header')
<div class="container-fluid">
    <div class="row mb-2 mx-2">
        <div class="col-sm-6">
            <h1 class="m-0"><b>AJUSTES DEL SISTEMA</b></h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}"><b>INICIO</b></a></li>
                <li class="breadcrumb-item active"><b>AJUSTES DEL SISTEMA</b></li>
            </ol>
        </div>
    </div>
</div>
<hr>
@stop

@section('content')
<br>
<div class="row mx-3">
    <div class="col-md-12">
        <div class="card card-outline card-warning shadow">
            <div class="card-header">
                <h3 class="card-title"><b>DATOS DE LA INSTITUCION</b></h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i> 
                    </button>
                </div>
            </div>
            <div class="card-body">
                <form action="{{url('/admin/ajustes/create')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-8">
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for=""><b>NOMBRE DE LA INSTITUCION  : </b><b style="color: red;">*</b></label>
                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-home"></i></span>
                                            </div>
                                            <input type="text" class="form-control" name="nombre" value="{{old('nombre', $ajustes->nombre ?? '')}}" placeholder="Nombre..." required>
                                        </div>
                                        @error('nombre')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label for=""><b>DESCRIPCION : </b><b style="color: red;">*</b></label>
                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-list"></i></span>
                                            </div>
                                            <input type="text" class="form-control" name="descripcion" value="{{old('descripcion', $ajustes->descripcion ?? '')}}" placeholder="Descripcion..." required>
                                        </div>
                                        @error('descripcion')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for=""><b>SUCURSAL  : </b><b style="color: red;">*</b></label>
                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-home"></i></span>
                                            </div>
                                            <input type="text" class="form-control" name="sucursal" value="{{old('sucursal', $ajustes->sucursal ?? '')}}" placeholder="Sucursal..." required>
                                        </div>
                                        @error('sucursal')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for=""><b>DIVISAS : </b><b style="color: red;">*</b></label>
                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-money-bill-alt"></i></span>
                                            </div>
                                            <select name="divisa" id="divisa" class="form-control" required> 
                                                <option value="">Seleccionar...</option> 
                                                @if (is_array($divisas) || is_object($divisas))
                                                @foreach ($divisas as $divisa)
                                                    <option value="{{ $divisa['symbol'] }}"
                                                     {{ old('divisa', $ajustes->divisa ?? '') == $divisa['symbol'] ? 'selected' : '' }}>
                                                        {{ $divisa['name'] . " (" . $divisa['symbol'] . ")" }}
                                                    </option>
                                                @endforeach
                                                @endif
                                            </select>
                                        </div>
                                        @error('divisa')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for=""><b>DIRECCION DE LA INSTITUCION : </b><b style="color: red;">*</b></label>
                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                            </div>
                                            <input type="text" class="form-control" name="direccion" value="{{old('direccion', $ajustes->direccion ?? '')}}" placeholder="Direccion..." required>
                                        </div>
                                        @error('direccion')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for=""><b>CORREO ELECTRONICO  : </b><b style="color: red;">*</b></label>
                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                            </div>
                                            <input type="email" class="form-control" name="correo_electronico" value="{{old('correo_electronico', $ajustes->correo_electronico ?? '')}}" placeholder="Correo Electronico..." required>
                                        </div>
                                        @error('correo_electronico')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for=""><b>TELEFONO : </b><b style="color: red;">*</b></label>
                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-phone-alt"></i></span>
                                            </div>
                                            <input type="text" class="form-control" name="telefono" value="{{old('telefono', $ajustes->telefono ?? '')}}" placeholder="Telefono..." required>
                                        </div>
                                        @error('telefono')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4"> 
                                    <div class="form-group">
                                        <label for=""><b>PAGINA WEB :</b></label>
                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-globe"></i></span>
                                            </div>
                                            <input type="text" class="form-control" name="pagina_web" value="{{old('pagina_web', $ajustes->pagina_web ?? '')}}" placeholder="Pagina Web...">
                                        </div>
                                        @error('pagina_web')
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
                                        <label for=""><b>LOGO PRINCIPAL : </b>
                                        @if (!isset($ajustes) || !$ajustes->logo)
                                        <b style="color: red;">*</b>
                                        @endif
                                        </label>
                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-image"></i></span>
                                            </div>
                                            <input type="file" class="form-control" name="logo" id="logo" onchange="mostrarImagen(event)" accept="image/*" @if (!isset($ajustes) || !$ajustes->logo) required @endif>
                                        </div>
                                        <center>
                                            @if (isset($ajustes) && $ajustes->logo)
                                                <img id="prewiew1" src="{{ asset('storage/' .$ajustes->logo) }}" class="img-circle foto_logo">
                                            @else
                                                <img id="prewiew1" src="{{ asset('image/logo_usuario.png') }}" class="img-circle" style="max-width: 170px; height: auto; margin-top: 10px;">
                                            @endif
                                        </center>
                                        @error('logo')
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
                                <button class="btn btn-warning elevation-1" type="submit"><i class="fas fa-save mr-2"></i><b>GUARDAR CAMBIOS</b></button>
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
    .foto_logo {
        width: 190px;
        height: 190px;
        object-fit: cover;
        margin-top: 8px;
    }
</style>
@stop

@section('js')

@stop