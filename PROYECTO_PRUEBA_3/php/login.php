<?php
session_start(); // Inicia la sesión
include 'db.php'; //Unimos la base de datos

//Variables identificadas de Usuario y Contraseña
$correo_ingresado = $_POST['correo'] ?? '';
$pass_ingresada   = $_POST['contraseña'] ?? '';

//Consulta preparada
$stmt = $conexion->prepare("SELECT id, nombre, contraseña FROM usuarios WHERE correo = ?");
$stmt->bind_param("s", $correo_ingresado);
$stmt->execute();
$resultado = $stmt->get_result();

// --- Función para mostrar el error con estilo ---
function mostrarError($titulo, $mensaje, $botonTexto, $botonUrl, $color) {
    echo "
    <!DOCTYPE html>
    <html lang='es'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Error de Acceso</title>
        <style>
            body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f6; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
            .card { background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); text-align: center; max-width: 400px; width: 90%; border-top: 5px solid $color; }
            h2 { color: #333; margin-bottom: 10px; }
            p { color: #666; line-height: 1.5; margin-bottom: 1.5rem; }
            .btn { background-color: $color; color: white; padding: 10px 25px; text-decoration: none; border-radius: 5px; font-weight: bold; transition: opacity 0.3s; }
            .btn:hover { opacity: 0.8; }
        </style>
    </head>
    <body>
        <div class='card'>
            <h2>$titulo</h2>
            <p>$mensaje</p>
            <a href='$botonUrl' class='btn'>$botonTexto</a>
        </div>
    </body>
    </html>";
}

if ($usuario = $resultado->fetch_assoc()) {
    if (password_verify($pass_ingresada, $usuario['contraseña'])) {
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nombre'] = $usuario['nombre'];
        $_SESSION['correo'] = $correo_ingresado; 
        $_SESSION['autenticado'] = true;

        header("Location: ../"); 
        exit();
    } else {
        // Error de Contraseña: Color Naranja
        mostrarError("Contraseña incorrecta", "La clave que ingresaste no coincide con nuestros registros.", "Reintentar", "../login.html", "#e67e22");
    }
} else {
    // Error de Usuario no encontrado: Color Rojo/Rosa
    mostrarError("Usuario no encontrado", "El correo ingresado no está registrado en nuestra plataforma.", "Crear una cuenta", "../register.html", "#e74c3c");
}
?>