@extends('adminlte::page')


@section('content_header')
<div class="container-fluid">
    <div class="row mb-2 mx-2">
        <div class="col-sm-6">
            <h1 class="m-0"><b>ERROR 403</b></h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}"><b>INICIO</b></a></li>
                <li class="breadcrumb-item active"><b>ERROR 403</b></li>
            </ol>
        </div>
    </div>
</div>
<hr>
@stop

@section('content')
<div class="error_container">
    <div class="error-code">403</div>

    <h1 class="error-title">Acceso Denegado</h1>

    <div class="error-content">
        <h2><i class="fas fa-exclamation-triangle text-danger fa-lg"></i></h2>

        <p class="error-message">
            Lo sentimos, pero no tienes los permisos necesarios para acceder a esta pagina.
            Contacta al administrador del sistema si crees que esto es un error.
        </p>

        <a href="{{ url()->previous() }}" class="btn btn-warning elevation-1 mr-2"><i class="fas fa-arrow-left mr-2"></i><b>VOLVER</b></a>

        <a href="{{ url('/admin') }}" class="btn btn-danger elevation-1"><i class="fas fa-ban mr-2"></i><b>VOLVER AL INICIO</b></a>
    </div>
</div>
@stop

@section('css')
<style>
    .error_container {
        margin: 20px auto 0;
        width: 600px;
        align-items: center;
        text-align: center;
    }

    .error-code {
        font-size: 8rem;
        font-weight: 800;
        color: #dc3545;
        line-height: 1;
        margin-bottom: 5px;
    }

    .error-title {
        font-size: 1.8rem;
        font-weight: 800;
        margin-bottom: 30px;
        text-transform: uppercase;
    }

    .error-message {
        font-size: 1rem;
        margin-bottom: 30px;
        line-height: 1.5;
        font-weight: 600;
        margin-top: 30px;
    }
</style>
@stop

@section('js')

@stop