<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informe del Cliente</title>
    <style>
        /* Estilos generales */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 10px;
            color: #333;
            font-size: 12px; /* Reducir el tamaño de la fuente */
        }

        .container {
            width: 100%;
            max-width: 793.7px; /* Ancho de un A4 en píxeles */
            margin: 0 auto;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: #f9f9f9;
            box-sizing: border-box;
        }

        /* Estilos para la card del cliente */
        .client-card {
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .client-card h2 {
            margin-top: 0;
            color: #007bff;
            font-size: 16px;
        }

        .client-card p {
            margin: 5px 0;
            font-size: 12px;
        }

        /* Estilos para la tabla */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            font-size: 12px;
        }

        table th, table td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        table th {
            background-color: #007bff;
            color: #fff;
        }

        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        table tr:hover {
            background-color: #f1f1f1;
        }

        /* Estilos para el footer */
        .footer {
            text-align: center;
            margin-top: 15px;
            font-size: 10px;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Card del Cliente -->
        <div class="client-card">
            <h2>Datos del Cliente</h2>
            <p><strong>Nombre:</strong> Juan Pérez</p>
            <p><strong>Email:</strong> juan.perez@example.com</p>
            <p><strong>Teléfono:</strong> +123 456 7890</p>
            <p><strong>Dirección:</strong> Calle Falsa 123, Ciudad, País</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>CUPS</th>
                    <th>Autoconsumida</th>
                    <th>Importada</th>
                    <th>Exportada</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($consumos as $consumo)
                <tr>
                    <td>{{ $consumo["cups"] }}</td>
                    <td>{{ number_format($consumo["autoconsumida"], 2) }}</td>
                    <td>{{ number_format($consumo["importada"], 2) }}</td>
                    <td>{{ number_format($consumo["exportada"], 2) }}</td>
                </tr>
                @endforeach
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

        <!-- Footer -->
        <div class="footer">
            Informe generado el {{ now()->format('d/m/Y') }}
        </div>
    </body>
</html>