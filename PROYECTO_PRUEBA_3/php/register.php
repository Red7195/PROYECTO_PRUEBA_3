<?php
include 'db.php'; // Unimos la base de datos

// Obtener datos ingrsados
$nombre = $_POST['nombre'] ?? '';
$apellidop = $_POST['apellidop'] ?? '';
$apellidom = $_POST['apellidom'] ?? '';
$correo = $_POST['correo'] ?? '';
$telefono = $_POST['telefono'] ?? '';
$direccion = $_POST['direccion'] ?? '';
$contraseña = $_POST['contraseña'] ?? '';
$confirmar_contraseña = $_POST['confirmar_contraseña'] ?? '';

//Esto limpia cualquier cosa que no sea un espacio o números.
$telefono = preg_replace('/[^0-9\s]/', '', $_POST['telefono']);

// --- Función para mostrar mensajes con estilo ---
function mostrarMensaje($titulo, $mensaje, $botonTexto, $botonUrl, $color) {
    echo "
    <!DOCTYPE html>
    <html lang='es'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>$titulo</title>
        <style>
            body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
            .card { background: white; padding: 2.5rem; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); text-align: center; max-width: 450px; width: 90%; border-top: 6px solid $color; }
            .icon { font-size: 50px; color: $color; margin-bottom: 15px; }
            h2 { color: #333; margin: 0 0 15px 0; }
            p { color: #555; line-height: 1.6; margin-bottom: 25px; font-size: 1.1rem; }
            .btn { background-color: $color; color: white; padding: 12px 30px; text-decoration: none; border-radius: 8px; font-weight: bold; display: inline-block; transition: transform 0.2s, opacity 0.3s; }
            .btn:hover { opacity: 0.9; transform: translateY(-2px); }
        </style>
    </head>
    <body>
        <div class='card'>
            <div class='icon'>" . ($color == '#2ecc71' ? '✅' : '❌') . "</div>
            <h2>$titulo</h2>
            <p>$mensaje</p>
            <a href='$botonUrl' class='btn'>$botonTexto</a>
        </div>
    </body>
    </html>";
}

// 1. Validar que las contraseñas coincidan también en el servidor (Seguridad extra)
if ($contraseña !== $confirmar_contraseña) {
    die("X Las contraseñas no coinciden.");
}


// 2. ENCRIPTAR LA CONTRASEÑA
// Esto convierte "1234" en algo como "$2y$10$abc..." que es imposible de descifrar
$password_segura = password_hash($contraseña, PASSWORD_DEFAULT);

// 3. Preparar consulta (Sin la columna confirmar_contraseña)
// Asegúrate de que tu tabla en MySQL NO tenga la columna 'confirmar_contraseña'
$stmt = $conexion->prepare("INSERT INTO usuarios (nombre, apellidop, apellidom, correo, telefono, direccion, contraseña) VALUES (?,?,?,?,?,?,?)");

// Vincular variables (ahora son 7 "s" el "s" significa que son String)
$stmt->bind_param("sssssss", $nombre, $apellidop, $apellidom, $correo, $telefono, $direccion, $password_segura);

// Usamos try-catch para atrapar el error de "Duplicate entry"
try {
    if ($stmt->execute()) {
        //Si esta ok redirige al Login.html
        mostrarMensaje("¡Registro Exitoso!", "Tu cuenta ha sido creada correctamente. Ya puedes acceder.", "Ir al Login", "../login.html", "#2ecc71");
    }
} catch (mysqli_sql_exception $e) {
    // Si el error es el código 1062 (Entrada duplicada)
    if ($e->getCode() == 1062) {
        mostrarMensaje("Correo ya registrado", "Lo sentimos, el correo <b>$correo</b> ya está en nuestra base de datos.", "Intentar con otro", "../register.html", "#e74c3c");
    } else {
        // Cualquier otro error de base de datos
        mostrarMensaje("Error técnico", "Ocurrió un error inesperado: " . $e->getMessage(), "Volver", "../register.html", "#444");
    }
}

$stmt->close();
$conexion->close();
?>