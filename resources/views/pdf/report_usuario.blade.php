<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Informe del Usuario</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #333;
            margin: 0;
            padding: 5px;
        }

        .container {
            width: 90%;
            max-width: 700px;
            margin: 0 auto;
            background: #f9f9f9;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .client-card {
            background: #fff;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ddd;
            margin-bottom: 15px;
        }

        .client-card h2 {
            margin: 0 0 8px;
            color: #007bff;
            font-size: 14px;
        }

        .client-card p {
            margin: 4px 0;
            font-size: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 10px;
        }

        th, td {
            padding: 6px 4px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #007bff;
            color: #fff;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }

        .footer {
            text-align: center;
            font-size: 10px;
            color: #777;
            margin-top: 15px;
        }
    </style>
</head>

<body>
<div class="container">

    <!-- Datos del usuario -->
    <div class="client-card">
        <h2>Informe de {{ $nombre }}</h2>
        <p><strong>Tipo:</strong> {{ ucfirst($identificador) }}</p>
        <p><strong>Año:</strong> {{ $anio }}</p>
        @if($identificador === 'mensual')
            <p><strong>Mes:</strong> {{ $mes }}</p>
        @endif
    </div>

    <!-- TABLA -->
    <table>
        <thead>
        <tr>
            @if($identificador === 'anual')
                <th>Mes</th>
            @else
                <th>CUPS</th>
            @endif
            <th>Autoconsumida (kWh)</th>
            <th>Importada (kWh)</th>
            <th>Exportada (kWh)</th>
        </tr>
        </thead>
            <tbody>
                {{-- INFORME ANUAL --}}
                @if($identificador === 'anual')
                    @foreach($consumos as $fila)
                        <tr>
                            <td>{{ \Carbon\Carbon::create()->month($fila['mes'])->translatedFormat('F') }}</td>
                            <td>{{ number_format($fila['autoconsumida'], 2) }}</td>
                            <td>{{ number_format($fila['importada'], 2) }}</td>
                            <td>{{ number_format($fila['exportada'], 2) }}</td>
                        </tr>
                    @endforeach
                @endif


                {{-- INFORME MENSUAL --}}
                @if($identificador === 'mensual')
                    @foreach($consumos as $consumo)
                        <tr>
                            <td>{{ $consumo['cups'] }}</td>
                            <td>{{ number_format($consumo['autoconsumida'], 2) }}</td>
                            <td>{{ number_format($consumo['importada'], 2) }}</td>
                            <td>{{ number_format($consumo['exportada'], 2) }}</td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
            <tfoot>
                <tr>
                    <th>Total</th>
                    <th>{{ number_format(collect($consumos)->sum('autoconsumida'), 2) }}</th>
                    <th>{{ number_format(collect($consumos)->sum('importada'), 2) }}</th>
                    <th>{{ number_format(collect($consumos)->sum('exportada'), 2) }}</th>
                </tr>
            </tfoot>
    </table>

    <div class="footer">
        Informe generado el {{ now()->format('d/m/Y') }}
    </div>

</div>
</body>
</html>
