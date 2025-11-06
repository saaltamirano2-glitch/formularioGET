<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos Recibidos - Método GET</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e3f2fd;
            margin: 0;
            padding: 0;
        }
        h1 {
            text-align: center;
            background-color: #0288d1;
            color: white;
            padding: 15px;
        }
        table {
            width: 70%;
            margin: 30px auto;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #b3e5fc;
        }
        .center {
            text-align: center;
        }
    </style>
</head>
<body>

    <h1>Datos Recibidos (Método GET)</h1>

    <table>
        <tr><th>Campo</th><th>Valor</th></tr>
        <tr><td>Nombre del sitio turístico</td><td><?= htmlspecialchars($_GET["nombre"] ?? "") ?></td></tr>
        <tr><td>Descripción</td><td><?= htmlspecialchars($_GET["descripcion"] ?? "") ?></td></tr>
        <tr><td>Provincia</td><td><?= htmlspecialchars($_GET["provincia"] ?? "") ?></td></tr>
        <tr><td>Tipo de turismo</td><td><?= htmlspecialchars($_GET["tipo"] ?? "") ?></td></tr>
        <tr><td>Servicios disponibles</td>
            <td>
                <?php
                    if (isset($_GET["servicios"])) {
                        echo htmlspecialchars(implode(", ", $_GET["servicios"]));
                    } else {
                        echo "Ninguno";
                    }
                ?>
            </td>
        </tr>
        <tr><td>Correo de contacto</td><td><?= htmlspecialchars($_GET["correo"] ?? "") ?></td></tr>
        <tr><td>Fecha de registro</td><td><?= htmlspecialchars($_GET["fecha"] ?? "") ?></td></tr>
    </table>

    <p class="center">
        <a href="formulario_get.html">🔙 Volver al formulario GET</a>
    </p>

</body>
</html>
