@extends('adminlte::master')

@inject('layoutHelper', 'JeroenNoten\LaravelAdminLte\Helpers\LayoutHelper')
@inject('preloaderHelper', 'JeroenNoten\LaravelAdminLte\Helpers\PreloaderHelper')

@section('adminlte_css')
@stack('css')
@yield('css')
<!-- CSS en <head> -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.5/css/lightbox.min.css">
<style>
    .dark-mode .imagen_barcode {
        filter: invert(1);
    }

    .dark-mode input[type="date"] {
        color-scheme: dark;
    }

    .dark-mode .info_bg {
        background-color: #ffc107 !important;
    }

    .dark-mode input {
      color-scheme: dark;
    }
</style>
@stop

@section('classes_body', $layoutHelper->makeBodyClasses())

@section('body_data', $layoutHelper->makeBodyData())

@section('body')
<div class="wrapper">

    {{-- Preloader Animation (fullscreen mode) --}}
    @if($preloaderHelper->isPreloaderEnabled())
        @include('adminlte::partials.common.preloader')
    @endif

    {{-- Top Navbar --}}
    @if($layoutHelper->isLayoutTopnavEnabled())
        @include('adminlte::partials.navbar.navbar-layout-topnav')
    @else
        @include('adminlte::partials.navbar.navbar')
    @endif

    {{-- Left Main Sidebar --}}
    @if(!$layoutHelper->isLayoutTopnavEnabled())
        @include('adminlte::partials.sidebar.left-sidebar')
    @endif

    {{-- Content Wrapper --}}
    @empty($iFrameEnabled)
        @include('adminlte::partials.cwrapper.cwrapper-default')
    @else
        @include('adminlte::partials.cwrapper.cwrapper-iframe')
    @endempty

    {{-- Footer --}}
    @hasSection('footer')
        @include('adminlte::partials.footer.footer')
    @endif

    {{-- Right Control Sidebar --}}
    @if($layoutHelper->isRightSidebarEnabled())
        @include('adminlte::partials.sidebar.right-sidebar')
    @endif

</div>
@stop

@section('adminlte_js')
@stack('js')
@yield('js')
@if ((($mensage = Session::get('mensaje')) && (($icono = Session::get('icono')))))
    <script>
        Swal.fire({
            position: "top-end",
            icon: "{{$icono}}",
            title: "{{$mensage}}",
            showConfirmButton: false,
            timer: 4000
        });
    </script>
@endif
<!-- JS antes de </body> -->
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.20/index.global.min.js'></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.5/js/lightbox.min.js"></script>

<!-- <script>
$(document).ready(function() {
   // Crear contenido del control sidebar
   var sidebarContent = `
       <div class="p-3">
           <h5><i class="fas fa-cog mr-3"></i>CONFIGURACION</h5>
           <hr class="mb-2">
           
           <h6>CAMBIAR TEMA</h6>
           <div class="form-group mb-3">
               <select id="theme-selector" class="form-control form-control-sm">
                   <option value="default">Por defecto</option>
                   <option value="primary">Azul (Primario)</option>
                   <option value="success">Verde</option>
                   <option value="danger">Rojo</option>
                   <option value="warning">Amarillo</option>
                   <option value="info">Celeste</option>
                   <option value="secondary">Gris</option>
               </select>
           </div>
           
           <div class="form-group mb-3">
               <div class="custom-control custom-switch">
                   <input type="checkbox" class="custom-control-input" id="dark-mode">
                   <label class="custom-control-label" for="dark-mode">MODO OSCURO</label>
               </div>
           </div>
           
           <hr class="mb-2">
           <h6>SISTEMA</h6>
           <small class="">
               <div><i class="fas fa-user mr-3"></i><b>{{ Auth::user()->name }}</b></div>
               <div><i class="far fa-calendar mr-3"></i><b>{{ date('d-m-Y') }}</b></div>
               <div><i class="far fa-clock mr-3"></i><b>{{ date('H:i:s A') }}</b></div>
           </small>
       </div>
   `;
    
   // Esperar a que todo cargue y luego insertar contenido
   setTimeout(function() {
       $('.control-sidebar').html(sidebarContent);
       
       // Arreglar el layout cuando se abre/cierra el sidebar
       $('[data-widget="control-sidebar"]').on('click', function() {
           setTimeout(function() {
               $('body').toggleClass('control-sidebar-slide-open');
           }, 100);
       });
       
   }, 100);
   
   // Cambiar tema
   $(document).on('change', '#theme-selector', function() {
       var theme = $(this).val();
       
       if (theme === 'default') {
           // Restaurar tema por defecto de AdminLTE
           $('.main-sidebar').removeClass('sidebar-dark-primary sidebar-dark-success sidebar-dark-danger sidebar-dark-warning sidebar-dark-info sidebar-dark-secondary')
                             .addClass('sidebar-dark-primary elevation-4');
           
           $('.main-header').removeClass('navbar-primary navbar-success navbar-danger navbar-warning navbar-info navbar-secondary')
                            .addClass('navbar-white navbar-light');
           
           $('.info-box-icon').removeClass('bg-info bg-primary bg-success bg-danger bg-warning bg-secondary')
                              .addClass('bg-warning');
           
           localStorage.setItem('selected-theme', 'default');
       } else {
           // Aplicar tema seleccionado
           $('.main-sidebar').removeClass('sidebar-dark-primary sidebar-dark-success sidebar-dark-danger sidebar-dark-warning sidebar-dark-info sidebar-dark-secondary')
                             .addClass('sidebar-dark-' + theme + ' elevation-4');
           
           $('.main-header').removeClass('navbar-primary navbar-success navbar-danger navbar-warning navbar-info navbar-secondary navbar-white navbar-light')
                            .addClass('navbar-' + theme + ' navbar-light');
           
           $('.info-box-icon').removeClass('bg-info bg-primary bg-success bg-danger bg-warning bg-secondary')
                              .addClass('bg-' + theme);
           
           localStorage.setItem('selected-theme', theme);
       }
   });
   
   // Modo oscuro
   $(document).on('change', '#dark-mode', function() {
       if ($(this).is(':checked')) {
           $('body').addClass('dark-mode');
           localStorage.setItem('dark-mode', 'true');
       } else {
           $('body').removeClass('dark-mode');
           localStorage.setItem('dark-mode', 'false');
       }
   });
   
   // Establecer valores por defecto
   setTimeout(function() {
       var savedTheme = localStorage.getItem('selected-theme');
       var darkMode = localStorage.getItem('dark-mode');
       
       if (savedTheme) {
           $('#theme-selector').val(savedTheme).trigger('change');
       } else {
           // Establecer "Por defecto" como selección inicial
           $('#theme-selector').val('default');
       }
       
       if (darkMode === 'true') {
           $('#dark-mode').prop('checked', true).trigger('change');
       }
   }, 100);
});
</script> -->
@stop