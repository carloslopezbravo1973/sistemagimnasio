<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CREDENCIAL OFICIAL</title>

    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            margin: 0;
            padding: 0;
        }

        .container {
            border: 1px solid #000;
            border-radius: 6px;
        }

        .header {
            text-align: center;
            margin-bottom: 5px;
            background-color: #17a2b9;
            padding: 10px;
            border-top-left-radius: 6px;
            border-top-right-radius: 6px;
        }

        .header h1 {
            color: #fff;
            font-size: 24px;
            margin: 0;
            padding: 0;
        }

        .summary-cards {
            display: flex;
            justify-content: space-between;
            margin-bottom: 25px;
            gap: 35px;
            padding: 10px 15px;
        }

        table {
            width: 100%;
        }
        .code {
            text-align: right;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>GYM ALITO - CREDENCIAL OFICIAL</h1>
        </div>

        <div class="summary-cards">
            <table>
                <tr>
                    <td>
                        <img src="{{ asset('storage/clientes/' . $cliente->foto) }}" alt="foto" width="180px" style="border-radius: 6px;">
                    </td>
                    <td>
                        <b>{{ $cliente->nombres }}</b> <br><br>
                        <b>N.DOC: </b>{{ $cliente->numero_documento }} <br><br>
                        <b>CEL: </b>{{ $cliente->celular }} <br><br>
                        <b>ESTADO: </b>{{ $cliente->estado }} <br>
                    </td>
                    <td class="code"> 
                        
                        @if ($barcodePNG)
                            <img src="{{ $barcodePNG }}" style="width: 160px; height: 160px; display: block; margin: 0 auto;"><br>
                            <b style=" font-size: 16px;">{{ $cliente->codigo_qr }}</b>
                        @else
                            <span class="badge badge-success p-2 elevation-1">ACTIVO</span>
                        @endif
                    </td>
                </tr>
            </table>
        </div>
        <p style="text-align: center; font-size: 16px; font-weight: bold;">Valido solo para el portador, Prohibida su reproduccion.</p>
        <br>
    </div>
</body>

</html>