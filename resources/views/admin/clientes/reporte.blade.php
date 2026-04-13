<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Clientes</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            color: #1f2937;
            font-size: 12px;
            line-height: 1.45;
            margin: 10px;
        }

        .header {
            background: #eef2ff;
            border-radius: 6px;
            border: 1px solid #d1d5db;
        }

        table.schedule {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 10.5px;
        }

        .schedule thead th {
            background: #eef2ff;
            color: #1e1b4b;
            border: 1px solid #c7d2fe;
            padding: 6px;
            text-align: center;
            font-weight: 700;
            text-transform: uppercase;
        }

        .schedule tbody td {
            border: 1px solid #d1d5db;
            padding: 5px 6px;
            text-align: right;
        }

        .schedule tbody td.left {
            text-align: left;
        }

        .section {
            margin-top: 22px;
        }

        .section h3 {
            margin: 0 0 8px 0;
            font-size: 13px;
            color: #111827;
            border-left: 4px solid #4f46e5;
            padding-left: 8px;
            text-transform: uppercase;
        }

        .footer {
            margin-top: 20px;
            font-size: 11px;
            color: #6b7280;
            text-align: center;
        }

    </style>
</head>

<body>
    <div class="header">
        <table border="0" style="font-size: 8px; width: 100%;"> 
            <tr>
                <td width="150px" style="text-align: center;">
                    <b>{{$ajuste->nombre}}</b> <br>
                    Email: {{$ajuste->correo_electronico}} <br>
                    Tel: {{$ajuste->telefono}} <br>
                    Dir.: {{$ajuste->direccion}} <br>
                </td>
                <td style="text-align: center;"><h1>{{$ajuste->nombre}}</h1></td>
                <td style="text-align: right; padding: 5px;"><img src="{{asset('storage/'. $ajuste->logo)}}" width="50px" height="50px" alt="" style="border-radius: 50%;"></td>
            </tr>
        </table>
    </div>

    <div class="section">
        <h3>Reporte de Clientes</h3>
        <table class="schedule">
            <thead>
                <tr>
                    <th>Nro.</th>
                    <th>Nombres</th>
                    <th>Email</th>
                    <th>no. doc</th>
                    <th>celular</th>
                    <th>genero</th>
                    <th>foto</th>
                </tr>
            </thead>
            <tbody>
            @php
            $contador = 1;
            @endphp
            @forelse ($clientes as $cliente)
                <tr>
                    <td style="text-align:center;">{{$contador++}}</td>
                    <td style="text-align:center;">{{$cliente->nombres}}</td>
                    <td style="text-align:center;">{{$cliente->email}}</td>
                    <td style="text-align:center;">{{$cliente->numero_documento}}</td>
                    <td style="text-align:center;">{{$cliente->celular}}</td>
                    <td style="text-align:center;">{{$cliente->genero}}</td>
                    <td style="text-align:center;"><img src="{{ asset('storage/clientes/' . $cliente->foto) }}" alt="foto" width="35px" height="35px" style="border-radius: 50%;"></td>
                </tr>
                @empty
                <tr>
                    <th colspan="7" height="30px" style="text-align:center;">NO EXISTEN DATOS DISPONIBLES</th>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="footer">
        Documento generado por el Sistema el {{ now()->format('d-m-Y H:i A') }}.
    </div>
</body>

</html>