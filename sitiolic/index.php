
<html>
	<head>
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
		<style>
			body {
				width: 100%;
				background-color:#FEF5E7;
				
			}
			h1{
				padding:10;
			}
			header{
				width: 100%;
				height: 10%;
				background-color: #171717;
				color: #FFFFFF;
			}
			.conectar {
				width: 100%;
				background-color: #171717;
				color: #FFFFFF;
			}
		</style>
	</head>
    <body>
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
        <?php
            session_start();
        ?>
		<header>
			<h1>UMSA</h1>
		</header>
		
		<nav class="navbar navbar-expand-lg bg-secondary-subtle">
		  <div class="container-fluid">

			<div class="collapse navbar-collapse" id="navbarNav">
			  <ul class="navbar-nav">
				<li class="nav-item">
				  <a class="nav-link active" aria-current="page" href="#">Home</a>
				</li>
				<li class="nav-item">
				  <a class="nav-link" href="#">Listado</a>
				</li>
				<li class="nav-item">
				  <a class="nav-link" href="#">Administrador</a>
				</li>
			  </ul>
			</div>
		  </div>
		</nav>
		<div class="conectar">
			<?php
            if(isset($_SESSION["Usuario"]))
			{
                echo"Usuario: ".$_SESSION["Usuario"]." ";
				echo "<a href='salir.php'>Salir</a>";
               }
			else {
                   echo'<a href="login.php" style="color:#FFFFFF; padding:10;" class="link-offset-2 link-underline link-underline-opacity-0">Ingresar</a>';
			}
            ?>
		</div>


        <div style="float:left;background-color:#6DB0A7; width:1024px;height:100px;">
            UMSA
			<div style="float:right;">
                
            </div>
        </div>

		<?php
		$db=mysqli_connect('localhost','root','','sitiobd');
		$resultado=mysqli_query($db,'select * from contenido');
		while ($fila=mysqli_fetch_array($resultado))
		{
		?>
        <div style="float:left;width:1024px">
        </div>
        <div style="float:left;background-color:#E63310;width=1024px;">
            <br>
            <img src="./imagenes/<?php echo $fila["imagen"];?>" style="width: 100px;height: 100px;">
			<?php echo $fila["contenido"];?>
        </div>
		<?php
		}
		?>
    </body>
</html>