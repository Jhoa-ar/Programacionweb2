<?php
session_start();
$Usuario = $_POST["Usuario"];
$Clave = $_POST["Clave"];
$_SESSION["Usuario"] = $Usuario;


if (($Usuario == "Missa" && $Clave == "") || 
    ($Usuario == "Jhoana Nicol" && $Clave == "N31032006")) {
    header("Location:index.php");
    exit;
}

header("Location:login.php");
exit;
?>
