<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = htmlspecialchars($_POST['nombre']);
    $telefono = htmlspecialchars($_POST['telefono']);
    $direccion = htmlspecialchars($_POST['direccion']);
    $correo = htmlspecialchars($_POST['correo']);
    $mensaje = htmlspecialchars($_POST['mensaje']);

    $destinatario = "cristianrosario30092000@gmail.com"; // 👉 cambia por tu correo real
    $asunto = "Nueva cita desde la página web";
    $cuerpo = "Has recibido una nueva cita:\n\n";
    $cuerpo .= "Nombre: $nombre\n";
    $cuerpo .= "Teléfono: $telefono\n";
    $cuerpo .= "Dirección: $direccion\n";
    $cuerpo .= "Correo: $correo\n";
    $cuerpo .= "Mensaje:\n$mensaje\n";

    $headers = "From: $correo";

    if (mail($destinatario, $asunto, $cuerpo, $headers)) {
        echo "<h2>✅ Tu cita fue enviada con éxito.</h2>";
    } else {
        echo "<h2>❌ Error al enviar el formulario. Intenta de nuevo.</h2>";
    }
}
?>
