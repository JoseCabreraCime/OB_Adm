<?php

// CONFIGURA TU CORREO DESTINO:
$destino = "josecc2021@zohomail.com"; // <-- Cámbialo

if($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre   = strip_tags($_POST['nombre']);
    $telefono = strip_tags($_POST['telefono']);
    $correo   = strip_tags($_POST['correo']);
    $mensaje  = strip_tags($_POST['mensaje']);

    $asunto = "Nuevo mensaje desde el sitio web";

    $contenido  = "Nombre: $nombre\n";
    $contenido .= "Teléfono: $telefono\n";
    $contenido .= "Correo: $correo\n";
    $contenido .= "Mensaje:\n$mensaje\n\n";

    $headers  = "From: $correo \r\n";
    $headers .= "Reply-To: $correo \r\n";

    if(mail($destino, $asunto, $contenido, $headers)){
        echo "<script>alert('Mensaje enviado correctamente');window.location='index.html'</script>";
    } else {
        echo "<script>alert('Error al enviar');window.location='index.html'</script>";
    }
}
// segura anti-spam
if(!filter_var($correo, FILTER_VALIDATE_EMAIL)){
   die("Correo no válido");
}

?>
