<?php
$ci = $_GET["ci"];
$db = mysqli_connect('localhost', 'root', '', 'sitiobd');
$resultado = mysqli_query($db, 'SELECT * FROM persona WHERE ci=' . $ci);
$fila = mysqli_fetch_array($resultado);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar Persona</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, rgba(34,28,24,0.85), rgba(70,50,40,0.85));
            color: #f5f0eb;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card-cafe {
            background: rgba(60, 40, 30, 0.85);
            border-radius: 20px;
            padding: 30px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 0 30px rgba(0,0,0,0.6);
        }

        .card-cafe h2 {
            text-align: center;
            color: rgb(166,124,82);
            margin-bottom: 25px;
        }

        .form-label {
            color: rgb(166,124,82);
        }

        .form-control {
            background-color: rgba(50,35,25,0.8);
            border: 1px solid rgb(166,124,82);
            color: #f5f0eb;
            border-radius: 10px;
        }

        .form-control:focus {
            box-shadow: 0 0 10px rgba(166,124,82,0.4);
            border-color: rgb(184,134,88);
        }

        .btn-primary {
            background-color: rgb(166,124,82);
            border: none;
            color: #f5f0eb;
        }

        .btn-secondary {
            background-color: #3a1f0f;
            border: none;
            color: #f5f0eb;
        }

        .btn:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>
<div class="card-cafe">
    <h2>Modificar Persona</h2>
    <form method="GET" action="gmodificar.php">
        <input type="hidden" name="ci" value="<?php echo $fila["ci"]; ?>"/>

        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" value="<?php echo $fila["nombre"]; ?>"/>
        </div>

        <div class="mb-3">
            <label class="form-label">Apellido</label>
            <input type="text" name="apellido" class="form-control" value="<?php echo $fila["apellido"]; ?>"/>
        </div>

        <div class="d-flex justify-content-between">
            <input type="submit" name="Aceptar" value="Aceptar" class="btn btn-primary"/>
            <input type="submit" name="Cancelar" value="Cancelar" class="btn btn-secondary"/>
        </div>
    </form>
</div>
</body>
</html>
