@extends('adminlte::page')


@section('content_header')
<div class="container-fluid">
    <div class="row mb-2 mx-2">
        <div class="col-sm-6">
            <h1 class="m-0"><b>MODULO BACKUPS</b></h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}"><b>INICIO</b></a></li>
                <li class="breadcrumb-item active"><b>MODULO BACKUPS</b></li>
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

        <!-- <div class="row mb-2">
            <div class="col-md-12">
                <button id="start-backups" class="btn btn-warning elevation-1"><i class="fas fa-save mr-2"></i><b>CREAR
                        BACKUP</b></button>

                <div class="progress mt-3" style="height: 25px; display:none; border-radius: 8px;"
                    id="progress-containers">
                    <div id="backup-progress" class="progress-bar progress-bar-striped progress-bar-animated bg-success"
                        role="progressbar" style="width: 0%; border-radius: 8px;" aria-valuenow="0" aria-valuemin="0"
                        aria-valuemax="100">
                        0%
                    </div>
                </div>
                <div id="status-message" class="mt-2 text-success font-weight-bold"></div>
            </div>
        </div> -->

        <div class="card card-outline card-warning shadow">
            <div class="card-header">
                <h3 class="card-title"><b>BACKUPS REGISTRADOS</b></h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-warning elevation-1 mr-2" id="start_button"><i
                            class="fas fa-save mr-2"></i><b>CREAR BACKUP</b></button>
                </div>
            </div>
            <div class="card-body">
                <table id="example1" class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th style="text-align: center;">Nro.</th>
                            <th>NOMBRE DEL BACKUP</th>
                            <th style="text-align: center;">TAMAÑO</th>
                            <th style="text-align: center;">FECHA DE REGISTRO</th>
                            <th style="text-align: center;">ACCIONES</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($backups as $backup)
                            <tr>
                                <td style="text-align: center;">{{ $loop->iteration }}</td>
                                <td>{{ $backup['name'] }}</td>
                                <td style="text-align: center;">{{ number_format($backup['size'] / 1024 / 1024, 2) }} - MB
                                </td>
                                <td style="text-align: center;">{{ date('d-m-Y H:i:s A', $backup['last_modified']) }}</td>
                                <td>
                                    <div class="d-flex justify-content-center" style="gap: 6px;">
                                        <a href="{{route('admin.backups.descargar', ['file' => $backup['name']])}}"
                                            class="btn btn-success elevation-1"><i
                                                class="fas fa-arrow-down mr-2"></i>DESCARGAR BACKUP</a>

                                        <form action="{{ route('admin.backups.delete', ['file' => $backup['name']]) }}"
                                            method="post"
                                            onsubmit="return confirm('ESTA SEGURO DE ELIMINAR EL REGISTRO...')">
                                            @csrf
                                            <button type="submit" class="btn btn-danger elevation-1"><i
                                                    class="fas fa-trash-alt mr-2"></i>ELIMINAR BACKUP</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div id="mi_modal" class="modal-overlay">
    <div class="modal-box">
        <hr>
        <h4><b>CREANDO BACKUP</b></h4>
        <p>Por Favor espere que termine el proceso de creacion...</p>
        <div class="progress mt-3" style="height: 25px; border-radius: 8px; display:none;" id="progresos_containers">
            <div id="backup_progresos" class="progress-bar progress-bar-striped progress-bar-animated bg-success"
                role="progressbar" style="width: 0%; border-radius: 8px;" aria-valuenow="0" aria-valuemin="0"
                aria-valuemax="100">
                0%
            </div>
        </div>
        <div id="stado_message" class="mt-2 text-success font-weight-bold"></div>
        <br>
        <button id="closeBtn" class="btn btn-warning elevation-1"><i class="fas fa-ban mr-2"></i><b>CERRAR</b></button>
    </div>
</div>

@stop

@section('css')
<link rel="stylesheet" href="{{asset('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css')}}">
<link rel="stylesheet" href="{{asset('plugins/datatables-responsive/css/responsive.bootstrap4.min.css')}}">
<style>
    #example1_wrapper .dt-buttons {
        display: flex;
        gap: 5px;
        margin-bottom: 8px;
        margin-top: 8px;
        margin-left: 6px;
    }

    #example1_wrapper .btn {
        border-radius: 4px;
        padding: 5px 10px;
        font-size: 14px;
        font-weight: bold;
    }

    #example1_wrapper table td {
        vertical-align: middle;
    }

    #example1_wrapper .dataTables_paginate ul li a {
        color: inherit;
        box-shadow: none;
    }

    #example1_wrapper .dataTables_paginate ul li.active a {
        color: black;
        background-color: #ffc107;
        border-color: #ffc107;
        box-shadow: none;
    }

    .modal-overlay {
        display: none;
        position: fixed;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1050;
    }

    .modal-overlay.show {
        display: block;
    }

    .modal-box {
        background: white;
        width: 100%;
        max-width: 700px;
        margin: 100px auto;
        padding: 20px;
        border-radius: 6px;
        position: relative;
    }

    .modal-close {
        position: absolute;
        float: right;
    }
</style>
@stop

@section('js')
<script src="{{url('plugins/datatables-responsive/js/dataTables.responsive.min.js')}}"></script>
<script src="{{url('plugins/datatables-responsive/js/responsive.bootstrap4.min.js')}}"></script>
<script>
    $(function () {
        $("#example1").DataTable({
            "pageLength": 5,
            "language": {
                "emptyTable": "No hay información",
                "info": "Mostrando _START_ a _END_ de _TOTAL_ Backups",
                "infoEmpty": "Mostrando 0 a 0 de 0 Backups",
                "infoFiltered": "(Filtrado de _MAX_ total Backups)",
                "infoPostFix": "",
                "thousands": ",",
                "lengthMenu": "Mostrar _MENU_ Backups",
                "loadingRecords": "Cargando...",
                "processing": "Procesando...",
                "search": "Buscador:",
                "zeroRecords": "Sin resultados encontrados",
                "paginate": {
                    "first": "Primero",
                    "last": "Ultimo",
                    "next": "Siguiente",
                    "previous": "Anterior"
                }
            },
            "responsive": true,
            "lengthChange": true,
            "autoWidth": false,
            buttons: [
                { text: '<i class="far fa-copy"></i>&nbsp;&nbsp; COPIAR', extend: 'copyHtml5', className: 'btn btn-secondary elevation-1' },
                { text: '<i class="far fa-file-pdf"></i>&nbsp;&nbsp; PDF', extend: 'pdfHtml5', className: 'btn btn-danger elevation-1' },
                { text: '<i class="fas fa-file-csv"></i>&nbsp;&nbsp; CSV', extend: 'csvHtml5', className: 'btn btn-info elevation-1' },
                { text: '<i class="far fa-file-excel"></i>&nbsp;&nbsp; EXCEL', extend: 'excelHtml5', className: 'btn btn-success elevation-1' },
                { text: '<i class="fas fa-print"></i>&nbsp;&nbsp; IMPRIMIR', extend: 'print', className: 'btn btn-warning elevation-1' }
            ],
        }).buttons().container().appendTo('#example1_wrapper .row:eq(0)');
    });
</script>

<script>
    document.getElementById('start-backups').addEventListener('click', function () {
        const progressBar = document.getElementById('backup-progress');
        const container = document.getElementById('progress-containers');
        const progressText = document.getElementById('status-message');
        container.style.display = 'flex';

        let width = 4;

        const setProgress = (value, text = null) => {
            const progress = Math.max(0, Math.min(100, Number(value) || 0));
            progressBar.style.width = `${progress}%`;
            progressBar.textContent = `${Math.round(progress)}%`;

            if (text) {
                progressText.textContent = text;
            }
        };

        // Simulación visual mientras el servidor procesa
        const interval = setInterval(() => {
            if (width < 94) { // No llega al 100% hasta que el servidor confirme
                width += (94 - width) * 0.035 + 0.22;
                setProgress(width, 'GENERANDO EL BACKUP, POR FAVOR ESPERE...');
            }
        }, 140);

        fetch("{{ route('admin.backups.store') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({}),
        })
            .then(response => response.json())
            .then(data => {
                clearInterval(interval);
                progressBar.style.width = '100%';
                progressBar.textContent = 'COMPLETADO...';
                progressBar.classList.remove('progress-bar-animated');
                //document.getElementById('status-message').innerText = "Backup creado con éxito.";
                Swal.fire({
                    position: 'top-end',
                    icon: data.icon || "success",
                    title: data.message || 'BACKUP REGISTRADO...',
                    showConfirmButton: false,
                    timer: 3000,
                });

                setTimeout(() => {
                    window.location.reload();
                }, 900);
            })
            .catch(error => {
                // clearInterval(interval);
                // alert("Error al crear el backup");
            });
    });

</script>

<script>
    const startButton = document.getElementById('start_button');
    const modal = document.getElementById('mi_modal');
    const closeBtn = document.getElementById('closeBtn');
    const progresoBar = document.getElementById('backup_progresos');
    const containers = document.getElementById('progresos_containers');
    const progresosText = document.getElementById('stado_message');

    const createUrl = @json(route('admin.backups.store'));
    const csrftoken = @json(csrf_token());

    let backupRuning = false;

    containers.style.display = 'flex';

    const setRuningState = (running) => {
        backupRuning = running;

        if (running) {
            startButton.setAttribute('disabled', 'disabled');
            closeBtn.setAttribute('disabled', 'disabled');
        } else {
            startButton.removeAttribute('disabled');
            closeBtn.removeAttribute('disabled');
        }
    };

    const openModal = () => {
        modal.classList.add('show');
    };

    const closeModal = () => {
        if (backupRuning) {
            return;
        }

        modal.classList.remove('show');
    };

    closeBtn.addEventListener('click', () => {
        closeModal();
    });

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    let width = 4;

    const setProgress = (value, text = null) => {
        const progress = Math.max(0, Math.min(100, Number(value) || 0));
        progresoBar.style.width = `${progress}%`;
        progresoBar.textContent = `${Math.round(progress)}%`;

        if (text) {
            progresosText.textContent = text;
        }
    };

    const interval = setInterval(() => {
        if (width < 94) { // No llega al 100% hasta que el servidor confirme
            width += (94 - width) * 0.035 + 0.22;
            setProgress(width, 'GENERANDO EL BACKUP, POR FAVOR ESPERE...');
        }
    }, 140);

    const startBacupk = async () => {
        setRuningState(true);
        try {
            const response = await fetch(createUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrftoken,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({}),
            });

            const data = await response.json();

            if (!response.ok || !data.ok) {
                throw new Error(data.error || data.message || 'Error al crear el backup');
            }

            clearInterval(interval);
            progresoBar.style.width = '100%';
            progresoBar.textContent = 'COMPLETADO...';
            progresoBar.classList.remove('progress-bar-animated');

            setRuningState(false);

            Swal.fire({
                position: 'top-end',
                icon: data.icon || "success",
                title: data.message || 'BACKUP REGISTRADO...',
                showConfirmButton: false,
                timer: 4000,
            });

            setTimeout(() => {
                window.location.reload();
            }, 900);

        } catch (error) {
            Swal.fire({
                position: 'top-end',
                icon: "error",
                title: error.message || 'ERROR REGISTRADO...',
                showConfirmButton: false,
                timer: 4000,
            });

            setRuningState(false);
        }
    };

    startButton.addEventListener('click', () => {
        Swal.fire({
            title: 'CREAR BACKUP',
            text: 'Se Crearan un maximo de 5 Backups...',
            icon: 'warning',
            showDenyButton: true,
            confirmButtonText: 'Crear Backup',
            confirmButtonColor: '#3f6791',
            denyButtonColor: '#a5161d',
            denyButtonText: 'Cancelar',
        }).then((result) => {
            if (result.isConfirmed) {
                openModal();
                startBacupk();
            }
        });
    });

    window.addEventListener('beforeunload', (event) =>{
        if (!backupRuning) {
            return;
        }
        event.preventDefault();
        event.returnValue = '';
    });
</script>

@stop