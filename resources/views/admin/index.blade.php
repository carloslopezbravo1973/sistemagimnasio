@extends('adminlte::page')


@section('content_header')
<div class="container-fluid">
    <div class="row mb-2 mx-2">
        <div class="col-sm-6">
            <h4 class="m-0"><b>BIENVENIDO AL SISTEMA {{ Auth::user()->name }}</b></h4>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="" style="font-size: 19px;"><b>ROL -
                            {{ Auth::user()->roles->pluck('name')->implode(', ') }}</b></a></li>
            </ol>
        </div>
    </div>
</div>
<hr>
@stop

@section('content')
<div class="row mx-2">
    @can('Modulo Roles')
        <div class="col-md-3 col-sm-6 col-12">
            <a href="{{url('/admin/roles')}}" style="color: black; text-decoration: none;">
                <div class="info-box shadow">
                    <span class="info-box-icon bg-warning info_bg"><i class="far fa-id-card"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text text-uppercase font-weight-bold">roles registrados</span>
                        <span class="info-box-number">{{ $total_roles }} roles</span>
                    </div>
                </div>
            </a>
        </div>
    @endcan
    @can('Modulo Usuarios')
        <div class="col-md-3 col-sm-6 col-12">
            <a href="{{url('/admin/usuarios')}}" style="color: black; text-decoration: none;">
                <div class="info-box shadow">
                    <span class="info-box-icon bg-warning"><i class="fa fa-user-friends"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text text-uppercase font-weight-bold">usuarios registrados</span>
                        <span class="info-box-number">{{ $total_usuarios }} usuarios</span>
                    </div>
                </div>
            </a>
        </div>
    @endcan
    @can('Modulo Clientes')
        <div class="col-md-3 col-sm-6 col-12">
            <a href="{{url('/admin/clientes')}}" style="color: black; text-decoration: none;">
                <div class="info-box shadow">
                    <span class="info-box-icon bg-warning"><i class="fa fa-user-circle"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text text-uppercase font-weight-bold">clientes registrados</span>
                        <span class="info-box-number">{{ $total_clientes }} clientes</span>
                    </div>
                </div>
            </a>
        </div>
    @endcan
    @can('Modulo Tarifas')
        <div class="col-md-3 col-sm-6 col-12">
            <a href="{{url('/admin/tarifas')}}" style="color: black; text-decoration: none;">
                <div class="info-box shadow">
                    <span class="info-box-icon bg-warning"><i class="fa fa-th-large"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text text-uppercase font-weight-bold">planes registrados</span>
                        <span class="info-box-number">{{ $total_planes }} planes</span>
                    </div>
                </div>
            </a>
        </div>
    @endcan
</div>

<div class="row mx-2">
    @can('Modulo Promociones')
        <div class="col-md-3 col-sm-6 col-12">
            <a href="{{url('/admin/promociones')}}" style="color: black; text-decoration: none;">
                <div class="info-box shadow">
                    <span class="info-box-icon bg-warning"><i class="fa fa-sitemap"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text text-uppercase font-weight-bold">promociones registradas</span>
                        <span class="info-box-number">{{ $total_promociones }} promociones</span>
                    </div>
                </div>
            </a>
        </div>
    @endcan
    @can('Modulo Suscripciones')
        <div class="col-md-3 col-sm-6 col-12">
            <a href="{{url('/admin/suscripciones')}}" style="color: black; text-decoration: none;">
                <div class="info-box shadow">
                    <span class="info-box-icon bg-warning"><i class="fa fa-check-circle"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text text-uppercase font-weight-bold">suscripciones registradas</span>
                        <span class="info-box-number">{{ $total_suscripciones }} suscripciones</span>
                    </div>
                </div>
            </a>
        </div>
    @endcan
    @can('Modulo Asistencias')
        <div class="col-md-3 col-sm-6 col-12">
            <a href="{{url('/admin/asistencias')}}" style="color: black; text-decoration: none;">
                <div class="info-box shadow">
                    <span class="info-box-icon bg-warning"><i class="fa fa-list"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text text-uppercase font-weight-bold">asistencias registradas</span>
                        <span class="info-box-number">{{ $total_asistencias }} asistencias</span>
                    </div>
                </div>
            </a>
        </div>
    @endcan
    @can('Modulo Asistencias')
        <div class="col-md-3 col-sm-6 col-12">
            <a href="{{url('/admin/asistencias')}}" style="color: black; text-decoration: none;">
                <div class="info-box shadow">
                    <span class="info-box-icon bg-gradient-warning"><i class="fa fa-qrcode"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text text-uppercase font-weight-bold">registra tu asistencia</span>
                        <span class="info-box-number"></span>
                    </div>
                </div>
            </a>
        </div>
    @endcan
</div>

<div class="row mt-2">
    <div class="col-md-4"></div>
    <div class="col-md-4">
        <h2 id="reloj-hora" class="text-center font-weight-bold"></h2>
        <h5 id="reloj-fecha" class="text-center"></h5>
        <div class="row">
            <div class="col-12">
                <div class="card card-warning card-outline shadow">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="far fa-calendar-alt mr-2"></i><b>CALENDARIO</b>
                        </h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="calendar"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4"></div>
</div>

<div class="row mt-2 mx-2">
    @can('Modulo Usuarios')
        <div class="col-md-6">
            <div class="card card-warning card-outline shadow">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-2"></i><b>ASISTENCIAS POR MES</b>
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div>
                        <canvas id="myChart1"></canvas>
                    </div>
                </div>
            </div>
        </div>
    @endcan
    @can('Modulo Usuarios')
        <div class="col-md-6">
            <div class="card card-warning card-outline shadow">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-dollar-sign mr-2"></i><b>INGRESOS POR MES EN - {{ $ajuste->divisa ?? '' }}</b>
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div>
                        <canvas id="myChart2"></canvas>
                    </div>
                </div>
            </div>
        </div>
    @endcan
</div>

<div class="row mt-2 mx-2">
    @can('Modulo Usuarios')
        <div class="col-md-6">
            <div class="card card-warning card-outline shadow">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user-circle mr-2"></i><b>CLIENTES REGISTRADOS POR SUSCRIPCION</b>
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div>
                        <canvas id="myChart3"></canvas>
                    </div>
                </div>
            </div>
        </div>
    @endcan
    @can('Modulo Usuarios')
        <div class="col-md-6">
            <div class="card card-warning card-outline shadow">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-th-large mr-2"></i><b>TIPO DE PLANES</b>
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div>
                        <canvas id="estadoEspaciosPorTicket" width="370px" height="370px"></canvas>
                    </div>
                </div>
            </div>
        </div>
    @endcan
</div>
<br>
@stop

@section('css')

@stop

@section('js')

<script>
    const asistenciasData = @json(array_values($asistecias_data));
    const ctx1 = document.getElementById('myChart1').getContext('2d');
    new Chart(ctx1, {
        type: 'bar',
        data: {
            labels: ["Ene", "Feb", "Mar", "Abr", "May", "Jun", "Jul", "Ago", "Sep", "Oct", "Nov", "Dic"],
            datasets: [{
                label: 'ASISTENCIAS POR MES',
                data: asistenciasData,
                backgroundColor: 'rgba(75, 192, 192, 0.4)',
                borderWidth: 2,
                fill: true,
                borderColor: 'rgba(75, 192, 192, 1)',
                tension: 0.3
            }]
        },
        options: {
            scales: {
                y: {
                    ticks: {
                        beginAtZero: true
                    }
                }
            }
        }
    });
</script>

<script>
    const ingresoMontos = @json(array_values($ingresos_data));
    const ctx2 = document.getElementById('myChart2').getContext('2d');
    new Chart(ctx2, {
        type: 'bar',
        data: {
            labels: ["Ene", "Feb", "Mar", "Abr", "May", "Jun", "Jul", "Ago", "Sep", "Oct", "Nov", "Dic"],
            datasets: [{
                label: 'INGRESOS POR MES',
                data: ingresoMontos,
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                borderWidth: 1,
                hoverOffset: 4,
                fill: true,
                borderColor: 'rgba(54, 162, 235, 1)',
                tension: 0.3
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>

<script>
    const clientesArray = @json(array_values($clientesArray));
    const datosArray = @json(array_values($datosArray));
    const ctx3 = document.getElementById('myChart3').getContext('2d');
    new Chart(ctx3, {
        type: 'line',
        data: {
            labels: clientesArray,
            datasets: [{
                label: 'SUSCRIPCIONES POR MES',
                data: datosArray,
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                borderWidth: 2,
                borderColor: 'rgba(54, 162, 235, 1)',
            }]
        },
        options: {
            plugins: {
                filler: {
                    propagate: false,
                }
            },
            interaction: {
                intersect: false,
            },
            scales: {
                yAxes: [{
                    ticks: {
                        beginAtZero: true
                    }
                }]
            },

        }
    });
</script>

<script>
    @php
        $ticketsOcupados = 0;
        $espaciosLibres = 0;
        $espaciosMantenimiento = 0;
    @endphp
    @foreach ($tarifas as $tarifa)
        @php
            $tarifa_tipo = $tarifa->tipo;
            if ($tarifa_tipo == 'SEMANAS') {
                $ticketsOcupados++;
            } elseif ($tarifa_tipo == 'MESES') {
                $espaciosLibres++;
            } else {
                $espaciosMantenimiento++;
            }
        @endphp
    @endforeach

    const ticketsOcupados = {{ $ticketsOcupados }};
    const espaciosLibres = {{ $espaciosLibres }};
    const espaciosMantenimiento = {{ $espaciosMantenimiento }};
    const ctxPie = document.getElementById("estadoEspaciosPorTicket").getContext('2d');
    new Chart(ctxPie, {
        type: 'pie',
        data: {
            labels: ["POR SEMANA", "POR MES", "POR AÑO"],
            datasets: [{
                data: [ticketsOcupados, espaciosLibres, espaciosMantenimiento],
                backgroundColor: ['#17a2b8', '#28a745', '#ffc107'],
                fill: true,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            radius: '90%',
            plugins: {
                legend: {
                    position: 'top',
                }
            }
        }
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const calendar = new VanillaCalendar('#calendar', {
            type: 'default',
            settings: {

                lang: 'es',
                visibility: {
                    theme: 'light'
                }
            },
            locale: {
                months: [
                    'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                    'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
                ],
                weekday: ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb']
            },
            actions: {
                clickDay(event, self) {
                    console.log('Fecha seleccionada:', self.selectedDates[0]);
                }
            }
        });

        calendar.HTMLElement.style.width = '100%';
        calendar.HTMLElement.style.maxWidth = '100%';

        calendar.init();
    });
</script>

<script>
    function actualizarReloj() {
        const d = new Date();
        const dias = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
        const meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];

        const diaSemana = dias[d.getDay()];
        const dia = d.getDate();
        const mes = meses[d.getMonth()];
        const anio = d.getFullYear();

        let h = d.getHours();
        let m = d.getMinutes();
        let s = d.getSeconds();

        // Convertir a formato de 12 horas y determinar AM/PM
        let meridiano = h >= 12 ? 'PM' : 'AM';
        h = h % 12;
        h = h ? h : 12; // La hora '0' debe ser '12'

        m = m < 10 ? '0' + m : m;
        s = s < 10 ? '0' + s : s;

        document.getElementById('reloj-fecha').innerHTML = `${diaSemana}, ${dia} de ${mes} de ${anio}`;
        document.getElementById('reloj-hora').innerHTML = `${h}:${m}:${s} ${meridiano}`;
    }

    setInterval(actualizarReloj, 1000);
    actualizarReloj();
</script>

@stop