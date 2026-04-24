<?php
include("conexion.php");

$sql = "SELECT * FROM productos ORDER BY nombre ASC";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()) {
    echo $row['nombre'] . " - $" . $row['precio'] . "<br>";
}
?>