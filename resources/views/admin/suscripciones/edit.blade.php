@extends('adminlte::page')


@section('content_header')
<div class="container-fluid">
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1 class="m-0"><b>EDITAR SUSCRIPCION</b></h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}"><b>INICIO</b></a></li>
                <li class="breadcrumb-item"><a href="{{ url('/admin/suscripciones') }}"><b>SUSCRIPCIONES</b></a></li>
                <li class="breadcrumb-item active"><b>EDITAR SUSCRIPCION</b></li>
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
                <form action="{{url('/admin/suscripciones', $suscripcion->id)}}" method="post">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for=""><b>CLIENTES :</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-user"></i></span>
                                    </div>
                                    <input type="text" class="form-control" value="{{ $suscripcion->cliente->nombres }}"
                                        readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for=""><b>FECHA DE INICIO :</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="far fa-calendar-check"></i></span>
                                    </div>
                                    <input type="date" class="form-control" name=""
                                        value="{{ $suscripcion->fecha_inicio }}" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for=""><b>FECHA FINAL :</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="far fa-calendar-check"></i></span>
                                    </div>
                                    <input type="date" class="form-control" name=""
                                        value="{{ $suscripcion->fecha_final }}" disabled>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for=""><b>PLAN :</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-th-large"></i></span>
                                    </div>
                                    <input type="text" class="form-control" value="{{ $suscripcion->tarifa->nombre }}"
                                        readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for=""><b>PROMOCION :</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-sitemap"></i></span>
                                    </div>
                                    <input type="text" class="form-control"
                                        value="{{ $suscripcion->promocion->nombre ?? '' }}" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for=""><b>ESTADO :</b></label>
                                <div class="input-group mb-1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-th"></i></span>
                                    </div>
                                    <select name="estado" id="" class="form-control" required>
                                        <option value="">Seleccionar estado...</option>
                                        <option value="1" {{ old('estado', $suscripcion->estado) == '1' ? 'selected' : '' }}>ACTIVO</option>
                                        <option value="0" {{ old('estado', $suscripcion->estado) == '0' ? 'selected' : '' }}>INACTIVO</option>
                                    </select>
                                </div>
                                @error('estado')
                                    <small style="color:red">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <a href="{{ url('/admin/suscripciones') }}"
                                    class="btn btn-secondary mr-1 elevation-1 text-uppercase"><i
                                        class="fas fa-ban mr-2"></i><b>Cancelar</b></a>
                                <button class="btn btn-success elevation-1 text-uppercase" type="submit"><i
                                        class="fas fa-pencil-alt mr-2"></i><b>actualizar</b></button>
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