<form action="{{url('/admin/asistencias/create')}}" method="post">
    @csrf
    <div class="asitencia">
        <div class="header_asistencia">
            <h1>{{ $suscripcion->cliente->nombres }}</h1>
            <h1>{{ $suscripcion->cliente->codigo_qr }}</h1>

            <img src="{{ asset('storage/clientes/' . $suscripcion->cliente->foto) }}" alt="foto"
                class="img-circle elevation-1" style="max-width: 85px; height: auto;">
        </div>
        <div class="summary_cards">
            @php
                $fecha_actual = \Carbon\Carbon::today();
            @endphp
            <input type="text" name="id_suscripcion" value="{{ $suscripcion->id }}" required hidden>
            <input type="text" name="fecha_asistencia" value="{{ $fecha_actual }}" hidden>
            <table>
                <tr>
                    <td style="text-align: center;">
                        <b>PLAN NOMBRE</b><br>
                        <b>{{ $suscripcion->tarifa->nombre }}</b><br>
                        <b>{{ \Carbon\Carbon::parse($suscripcion->fecha_inicio)->format('d-m-Y') }}</b><br>
                    </td>
                    <td style="text-align: center; border-left: 1px solid #c3c5c5ff;">
                        <b style="color: red;">VENCIMIENTO</b><br>
                        <b>{{ \Carbon\Carbon::parse($suscripcion->fecha_final)->format('d-m-Y') }}</b><br>
                        @php
                            $cantidad = 0;
                            $semanas = $suscripcion->tarifa->tipo == 'SEMANAS' ? $cantidad = $suscripcion->tarifa->cantidad * 7 : '';
                            $meses = $suscripcion->tarifa->tipo == 'MESES' ? $cantidad = $suscripcion->tarifa->cantidad * 30 : '';
                            $year = $suscripcion->tarifa->tipo == 'AÑOS' ? $cantidad = $suscripcion->tarifa->cantidad * 360 : '';
                        @endphp
                        @if ($semanas)
                            <span class="badge badge-warning p-2 elevation-1">{{ $semanas }} días restantes</span>
                        @elseif ($meses)
                            <span class="badge badge-warning p-2 elevation-1">{{ $meses }} días restantes</span>
                        @elseif ($year)
                            <span class="badge badge-warning p-2 elevation-1">{{ $year }} días restantes</span>
                        @else
                            <span>{{ $cantidad }} días restantes</span>
                        @endif
                    </td>
                    <td style="text-align: center; border-left: 1px solid #c3c5c5ff;">
                        <b>HORA ENTRADA</b><br>
                        <b>{{ $hora_duplicada->hora_ingreso ?? '' }}</b><br><br>
                    </td>
                    <td style="text-align: center; border-left: 1px solid #c3c5c5ff;">
                        <b>HORA SALIDA</b><br>
                        <b>{{ $hora_duplicada->hora_salida ?? '' }}</b><br><br>
                    </td>
                    <td style="text-align: center; border-left: 1px solid #c3c5c5ff;">
                        <button class="btn btn-warning btn-sm elevation-1" type="submit"><i
                                class="fas fa-check mr-2"></i><b>REGISTRAR</b></button>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</form>