<html>
	<head>
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" 
		rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
	</head>
    <body>
        <center>
        <img src="./imagenes/usuario.png" style="padding:20px;width: 200px;height: 200px;">
        <br>
            <form action="validarlogin.php" method="POST">
                <label >Usuario</label>
                <input type="text" name="Usuario" value="">
                <br>
                <label >Clave</label>
                <input type="password" name="Clave" value="">
                <br>
                
                <input type="submit" name="Enviar" value="Enviar">
            </form>
       </center>
    </body>
</html>