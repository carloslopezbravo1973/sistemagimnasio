@extends('adminlte::page')


@section('content_header')
<div class="container-fluid">
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1 class="m-0"><b>EDITAR PLAN</b></h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}"><b>INICIO</b></a></li>
                <li class="breadcrumb-item"><a href="{{ url('/admin/tarifas') }}"><b>PLANES</b></a></li>
                <li class="breadcrumb-item active"><b>EDITAR PLAN</b></li>
            </ol>
        </div>
    </div>
</div>
<hr>
@stop

@section('content')
<br>
<div class="row">
    <div class="col-md-3"></div>
    <div class="col-md-6">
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
                <form action="{{url('/admin/tarifas', $tarifa->id)}}" method="post">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for=""><b>NOMBRE DEL PLAN : </b><b style="color: red;">*</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-tag"></i></span>
                                    </div>
                                    <input type="text" class="form-control" name="nombre" value="{{old('nombre', $tarifa->nombre)}}" placeholder="Nombre..." required>
                                </div>
                                @error('nombre')
                                    <small style="color:red">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for=""><b>TIEMPO DEL PLAN :</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="far fa-id-card"></i></span>
                                    </div>
                                    <input type="number" class="form-control" name="cantidad" min="0" value="{{old('cantidad', $tarifa->cantidad)}}" readonly>
                                </div>
                                @error('cantidad')
                                    <small style="color:red">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for=""><b>PRECIO DEL PLAN : </b><b style="color: red;">*</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-dollar-sign"></i></span>
                                    </div>
                                    <input type="number" class="form-control" name="costo" min="0" value="{{old('costo', $tarifa->costo)}}" required>
                                </div>
                                @error('costo')
                                    <small style="color:red">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for=""><b>TIPO DEL PLAN :</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-th-large"></i></span>
                                    </div>
                                    <select name="tipo" id="" class="form-control" disabled>
                                        <option value="">Seleccionar plan...</option>
                                        <option value="SEMANAS" {{ old('tipo', $tarifa->tipo) == 'SEMANAS' ? 'selected' : '' }}>SEMANAS</option>
                                        <option value="MESES" {{ old('tipo', $tarifa->tipo) == 'MESES' ? 'selected' : '' }}>MESES</option>
                                        <option value="AÑOS" {{ old('tipo', $tarifa->tipo) == 'AÑOS' ? 'selected' : '' }}>AÑOS</option>
                                    </select>
                                </div>
                                @error('tipo')
                                    <small style="color:red">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <a href="{{ url('/admin/tarifas') }}" class="btn btn-secondary mr-1 elevation-1 text-uppercase"><i class="fas fa-ban mr-2"></i><b>Cancelar</b></a>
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

@stop

@section('js')

@stop