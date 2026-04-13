@extends('adminlte::page')


@section('content_header')
<div class="container-fluid">
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1 class="m-0"><b>EDITAR PROMOCION</b></h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}"><b>INICIO</b></a></li>
                <li class="breadcrumb-item"><a href="{{ url('/admin/promociones') }}"><b>PROMOCIONES</b></a></li>
                <li class="breadcrumb-item active"><b>EDITAR PROMOCION</b></li>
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
                <form action="{{url('/admin/promociones', $promocion->id)}}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for=""><b>NOMBRE : </b><b style="color: red;">*</b></label>
                                        <div class="input-group mb-1">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="far fa-id-card"></i></span>
                                            </div>
                                            <input type="text" class="form-control" name="nombre" value="{{old('nombre', $promocion->nombre)}}" required>
                                        </div>
                                        @error('nombre')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for=""><b>PLANES : </b><b style="color: red;">*</b></label>
                                        <div class="input-group mb-1">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-th-large"></i></span>
                                            </div>
                                            <select name="tarifa_id" id="tarifa_id" class="form-control" required>
                                                <option value="">Seleccionar plan...</option>
                                                @foreach ($tarifas as $tarifa)
                                                    <option value="{{ $tarifa->id }}" {{ $tarifa->id == $promocion->tarifa_id ? 'selected' : '' }}>
                                                        {{ $tarifa->nombre }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @error('tarifa_id')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for=""><b>PRECIO DE OFERTA : </b><b style="color: red;">*</b></label>
                                        <div class="input-group mb-1">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fa fa-dollar-sign"></i></span>
                                            </div>
                                            <input type="number" class="form-control" min="0" name="precio" value="{{old('precio', $promocion->precio)}}" required>
                                        </div>
                                        @error('precio')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for=""><b>FECHA INICIO : </b><b style="color: red;">*</b></label>
                                        <div class="input-group mb-1">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="far fa-calendar-check"></i></span>
                                            </div>
                                            <input type="date" class="form-control" name="fecha_inicio" value="{{old('fecha_inicio', $promocion->fecha_inicio)}}" required>
                                        </div>
                                        @error('fecha_inicio')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for=""><b>FECHA FINAL : </b><b style="color: red;">*</b></label>
                                        <div class="input-group mb-1">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="far fa-calendar-check"></i></span>
                                            </div>
                                            <input type="date" class="form-control" name="fecha_final" value="{{old('fecha_final', $promocion->fecha_final)}}" required>
                                        </div>
                                        @error('fecha_final')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for=""><b>ESTADO :</b></label> 
                                        <div class="input-group mb-1">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-th-large"></i></span>
                                            </div>
                                           <select name="estado" id="" class="form-control" required>
                                                <option value="">Seleccionar estado...</option>
                                                <option value="1" {{ old('estado', $promocion->estado) == '1' ? 'selected' : '' }}>ACTIVO</option>
                                                <option value="0" {{ old('estado', $promocion->estado) == '0' ? 'selected' : '' }}>INACTIVO</option>
                                            </select>
                                        </div>
                                        @error('estado')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label for=""><b>DESCRIPCION :</b></label> 
                                        <div class="input-group mb-1">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-list"></i></span>
                                            </div>
                                            <input type="text" class="form-control" name="descripcion" value="{{old('descripcion', $promocion->descripcion)}}">
                                        </div>
                                        @error('descripcion')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">    
                                        <label for="" style="display: flex; align-items:center; justify-content:space-between"><b>BENEFICIOS :</b>
                                            <button class="btn btn-warning" type="button" id="addGoalInput"><i class="fas fa-plus"></i></button>
                                        </label>                                        
                                        <div id="goalContainer">
                                            @foreach ($detalle_Promociones as $detalle)
                                            <div class="input-group mb-2">
                                                <input type="text" class="form-control" value="{{ $detalle->beneficios }}" name="beneficios[]" aria-label="Recipient's username" aria-describedby="button-addon2">
                                                <button class="btn btn-danger removeGoalInput" type="button"><i class="fas fa-minus"></i></button>
                                            </div>
                                            @endforeach
                                        </div>
                                        @error('beneficios')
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
                                            @if ($promocion->foto)
                                                <img id="prewiew1" src="{{ asset('storage/promociones/' . $promocion->foto) }}" alt="foto" class="img-circle foto_promo">
                                            @else
                                                <img id="prewiew1" src="{{ asset('image/logo_usuario.png') }}" alt="foto" class="img-circle" style="max-width: 200px; height: auto; margin-top: 10px;">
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
                                <a href="{{ url('/admin/promociones') }}" class="btn btn-secondary mr-1 elevation-1 text-uppercase"><i class="fas fa-ban mr-2"></i><b>Cancelar</b></a>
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
    .foto_promo {
        width: 230px;
        height: 230px;
        object-fit: cover;
        margin-top: 5px;
    }
</style>
@stop

@section('js')
<script>
    $(document).ready(function () {
    // Add new input field for course goal
    $('#addGoalInput').on('click', function (e) {
        e.preventDefault(); // Prevent default behavior

        $('#goalContainer').append(`
            <div class="input-group mb-2">
                <input type="text" class="form-control" name="beneficios[]" aria-label="Recipient's username" aria-describedby="button-addon2">
                <button class="btn btn-danger removeGoalInput" type="button"><i class="fas fa-minus"></i></button>
            </div>
        `);
    });

    // Remove an input field
    $(document).on('click', '.removeGoalInput', function () {
        $(this).closest('div').remove();
    });
});
</script>
@stop