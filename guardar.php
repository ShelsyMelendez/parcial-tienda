<?php
include("conexion.php");

$nombre = $_POST['nombre'];
$precio = $_POST['precio'];
$categoria = $_POST['categoria'];
$disponible = isset($_POST['disponible']) ? 1 : 0;

if ($nombre == "" || $precio == "") {
    echo "Campos obligatorios";
} else {
    $sql = "INSERT INTO productos (nombre, precio, categoria, disponible)
            VALUES ('$nombre','$precio','$categoria','$disponible')";
    $conn->query($sql);
    echo "Producto guardado";
}
?>