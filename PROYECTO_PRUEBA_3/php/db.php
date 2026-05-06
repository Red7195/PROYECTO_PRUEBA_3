<?php
// db.php
$host = "localhost";
$user = "root";
$pass = "User.sede"; // contraseña del XAMPP
$db   = "REGISTROS"; //Base de Datos

//Aca se abre Conexión
$conexion = new mysqli($host, $user, $pass, $db);

//Mensaje de Error.
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
// No cerramos la conexión aquí, se usará en los otros archivos
?>