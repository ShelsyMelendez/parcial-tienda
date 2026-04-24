<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
}
?>

<form method="POST" action="guardar.php">
    Nombre: <input type="text" name="nombre" required><br>
    Precio: <input type="number" step="0.01" name="precio" required><br>

    Categoria:
    <select name="categoria">
        <option>Granos</option>
        <option>Lacteos</option>
        <option>Panaderia</option>
    </select><br>

    Disponible:
    <input type="checkbox" name="disponible" value="1"><br>

    <button type="submit">Guardar</button>
</form>