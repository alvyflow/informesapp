<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Informe del Usuario</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
            margin: 0;
            padding: 10px;
        }

        .container {
            width: 100%;
            max-width: 793px;
            margin: auto;
            background: #f9f9f9;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .client-card {
            background: #fff;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #ddd;
            margin-bottom: 20px;
        }

        .client-card h2 {
            margin: 0 0 10px;
            color: #007bff;
            font-size: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 11px;
        }

        th, td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
            text-align: right;
        }

        th {
            background: #007bff;
            color: #fff;
            text-align: center;
        }

        td:first-child, th:first-child {
            text-align: left;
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
        @foreach($consumos as $consumo)

            {{-- INFORME MENSUAL --}}
            @if($identificador === 'mensual')
                <tr>
                    <td>{{ $consumo['cups'] }}</td>
                    <td>{{ number_format($consumo['autoconsumida'], 2) }}</td>
                    <td>{{ number_format($consumo['importada'], 2) }}</td>
                    <td>{{ number_format($consumo['exportada'], 2) }}</td>
                </tr>
            @endif

            {{-- INFORME ANUAL (POR MESES) --}}
            @if($identificador === 'anual')
                @for($m = 1; $m <= 12; $m++)
                    <tr>
                        <td>{{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}</td>
                        <td>{{ number_format($consumo['autoconsumida'][$m] ?? 0, 2) }}</td>
                        <td>{{ number_format($consumo['importada'][$m] ?? 0, 2) }}</td>
                        <td>{{ number_format($consumo['exportada'][$m] ?? 0, 2) }}</td>
                    </tr>
                @endfor
            @endif

        @endforeach
        </tbody>
    </table>

    <div class="footer">
        Informe generado el {{ now()->format('d/m/Y') }}
    </div>

</div>
</body>
</html>
