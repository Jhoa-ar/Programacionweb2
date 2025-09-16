<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Personas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, rgba(34,28,24,0.85), rgba(70,50,40,0.85));
            color: #f5f0eb;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container-cafe {
            width: 90%;
            max-width: 1000px;
            background: rgba(60, 40, 30, 0.85);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.5);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: rgb(166,124,82);
        }

        .table {
            color: #f5f0eb;
            background-color: rgba(50, 35, 25, 0.8);
            border-radius: 10px;
            overflow: hidden;
        }

        .table th {
            background-color: rgba(60,40,30,0.9);
            color: rgb(166,124,82);
            border-bottom: 2px solid rgb(166,124,82);
        }

        .table td {
            vertical-align: middle;
        }

        .btn {
            box-shadow: 0 0 10px rgba(166,124,82,0.4);
            color: #f5f0eb;
        }

        .btn-success {
            background-color: rgb(166,124,82);
            border: none;
        }

        .btn-danger {
            background-color: #3a1f0f;
            border: none;
        }

        .btn-success:hover, .btn-danger:hover {
            opacity: 0.85;
        }
    </style>
</head>
<body>
<div class="container-cafe">
    <h2>Lista de Personas</h2>
    <?php
    $db = mysqli_connect('localhost', 'root', '', 'sitiobd');
    $resultado = mysqli_query($db, 'SELECT * FROM persona');
    ?>
    <table class="table table-hover text-center table-bordered">
        <thead>
        <tr>
            <th>CI</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Operaciones</th>
        </tr>
        </thead>
        <tbody>
        <?php
        while ($fila = mysqli_fetch_array($resultado)) {
            echo "<tr>";
            echo "<td>$fila[ci]</td>";
            echo "<td>$fila[nombre]</td>";
            echo "<td>$fila[apellido]</td>";
            echo "<td>
                    <a href='modificar.php?ci=$fila[ci]' class='btn btn-success btn-sm me-2'>Modificar</a>
                    <a href='eliminar.php?ci=$fila[ci]' class='btn btn-danger btn-sm'>Eliminar</a>
                  </td>";
            echo "</tr>";
        }
        ?>
        </tbody>
    </table>
</div>
</body>
</html>
