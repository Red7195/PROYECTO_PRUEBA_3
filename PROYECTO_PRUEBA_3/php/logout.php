<?php
//se Abre sesion, se mantiene la sesión y se Destruye tras cerrar sesión.
session_start();
session_unset();
session_destroy();

// Redirigir al login después de cerrar sesión
header("Location: ../login.html");
exit();
?>