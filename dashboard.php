<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
}
?>

<h2>Bienvenido</h2>
<a href="agregar.php">Agregar producto</a><br>
<a href="ver.php">Ver productos</a>