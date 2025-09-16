<?php
session_start();
?>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
body {
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', sans-serif;
    /* Fondo elegante: negro + café con transparencia */
    background: linear-gradient(rgba(34, 28, 24, 0.85), rgba(84, 63, 50, 0.85)), url('./imagenes/fondo.jpg') no-repeat center center fixed;
    background-size: cover;
    color: #f5f0eb;
}

header {
    background-color: rgba(60, 30, 10, 0.9);
    color: #f5f0eb;
    padding: 15px;
    text-align: center;
    font-size: 2rem;
    font-weight: bold;
    letter-spacing: 1px;
}

.barra-roja {
    background: linear-gradient(90deg, rgba(101, 67, 33, 0.9), rgba(150, 75, 0, 0.9));
    color: #f5f0eb;
    text-align: center;
    font-weight: bold;
    padding: 12px;
    font-size: 1.3rem;
    letter-spacing: 1px;
}

.conectar {
    background-color: rgba(240, 230, 220, 0.9);
    color: #171717;
    padding: 12px;
    text-align: right;
    border-bottom: 2px solid rgba(150, 75, 0, 0.8);
}

.conectar a {
    color: #6b4226;
    text-decoration: none;
    font-weight: bold;
    margin-left: 20px;
    transition: color 0.3s ease;
}

.conectar a:hover {
    color:rgb(201, 155, 128);
}

/* Card con imagen a la derecha y texto a la izquierda */
.chisme-card {
    display: flex;
    flex-direction: row;
    align-items: flex-start;
    justify-content: space-between;
    gap: 30px; /* <-- espacio entre el texto y la imagen */
    background: rgba(60, 40, 30, 0.85); /* café oscuro con transparencia */
    border-radius: 20px;
    padding: 40px 35px;
    margin: 50px auto;
    width: 80%;
    max-width: 1000px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.4);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.chisme-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 50px rgba(0,0,0,0.5);
}

.chisme-card .texto-chisme {
    flex: 1;
    padding-right: 30px;
}

.chisme-card h3 {
    height: 450px;
}

.chisme-card p {
    color: #f5f0eb;
    font-size: 1.05rem;
    line-height: 1.7;
}

.chisme-card img {
    width: 320px;
    height: 320px;
    border-radius: 50%;
    object-fit: cover;
    flex-shrink: 0;
    /* margin-left: 30px; */ /* ya no hace falta */
    box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.chisme-card img:hover {
    transform: scale(1.05);
    box-shadow: 0 15px 45px rgba(0,0,0,0.6);
}

.navbar {
    background-color: rgba(60, 30, 10, 0.9);
}

.navbar a {
    color: #f5f0eb;
}

.navbar a:hover {
    color: #d4b996;
}

/* Responsivo */
@media (max-width: 992px) {
    .chisme-card {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }
    .chisme-card .texto-chisme {
        padding-right: 0;
    }
    .chisme-card img {
        margin-left: 50px;
        margin-top: 25px;
        align-self: center;
    }
    .chisme-card h3 {
    color: rgb(122, 91, 51); /* elegante dorado */
    margin-bottom: 20px;
    font-size: 2rem;
    white-space: normal; /* permite que el texto se rompa */
}



}


</style>


</head>
<body>
    <header>
        <h1>UMSA CHISMES INFORMATICOS</h1>
    </header>

    <nav class="navbar navbar-expand-lg bg-secondary-subtle">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Inicio</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="#">Noticias</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Chismes</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Administradores</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="conectar">
        <?php
        if(isset($_SESSION["Usuario"])) {
            echo "Bienvenida, <strong>".$_SESSION["Usuario"]."</strong>";
            echo "<a href='salir.php'>Salir</a>";
        } else {
            echo '<a href="login.php">Ingresar</a>';
        }
        ?>
    </div>

    <div class="chisme-card">
        <h3>El secreto entre cartas</h3>
        <img src="./imagenes/1.png" width="250" height="250" alt="Chisme">
        <p>

Jhoana Nicol nunca pensó que una pequeña costumbre suya cambiaría todo: escribir cartas que nunca enviaba. Cada vez que sentía algo profundo por alguien, lo dejaba en papel y lo guardaba en una caja escondida en su habitación. Era su manera de liberar emociones sin que nadie lo supiera.

Pero un día, esa caja desapareció.

Entre nervios y miedo, descubrió que alguien había encontrado sus cartas. Para su sorpresa, el destinatario de una de ellas era nada más y nada menos que Henry Cavill, el hombre que para ella siempre había sido inalcanzable: elegante, misterioso, con una mirada que parecía leer corazones.

Henry, intrigado por las palabras sinceras y dulces de la carta, decidió buscar a Jhoana. No para burlarse ni reprochar, sino porque aquellas frases habían tocado algo dentro de él.

—¿Tú escribiste esto? —le preguntó un día, mostrándole la carta.

Jhoana, sonrojada, apenas pudo asentir. Estaba segura de que ese sería el momento más vergonzoso de su vida.

Pero Henry sonrió con ternura.
—Es la cosa más honesta y hermosa que alguien me ha dicho jamás.

A partir de ese instante, comenzó entre ellos una complicidad inesperada: paseos secretos, charlas interminables, risas que parecían borrar cualquier diferencia de edad o mundos distintos. Jhoana descubrió que Henry no era solo la estrella de cine que todos admiraban, sino un hombre con sueños, miedos y un corazón dispuesto a amar de verdad.

Con el tiempo, ya no hicieron falta cartas escondidas, porque cada sentimiento se compartía en miradas, abrazos y palabras al oído.

Bajo un cielo iluminado por faroles, Henry tomó la mano de Jhoana y dijo:
—Prométeme algo… que a partir de ahora, cada carta que escribas será conmigo a tu lado.

Ella sonrió, con lágrimas de felicidad, sabiendo que había encontrado en Henry no solo un amor, sino una historia digna de película.
        </p>
        
    </div>
</body>
</html>
