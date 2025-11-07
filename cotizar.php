<?php

/**
 * @version 1.0
 */

require("class.phpmailer.php");
require("class.smtp.php");

// Valores enviados desde el formulario
/* if ( !isset($_POST["nombre"]) || !isset($_POST["email"]) || !isset($_POST["mensaje"]) ) {
    die ("Es necesario completar todos los datos del formulario");
} */
$nombre = $_POST["nombre"];
$apellido = $_POST["apellido"];
$empresa = $_POST["empresa"];
$cuit = $_POST["cuit"];
$email = $_POST["email"];
$cp = $_POST["cp"];
$ciudad = $_POST["ciudad"];
$provincia = $_POST["provincia"];
$telefono = $_POST["telefono"];
$celular = $_POST["celular"];

$productos = $_POST["productos"];

/* $nombre = "test";
$email = "nicoari@hotmail.com";
$mensaje = "Mensaje recibido"; */

// Datos de la cuenta de correo utilizada para enviar vía SMTP
$smtpHost = "vps-3805043-x.dattaweb.com";  // Dominio alternativo brindado en el email de alta 
$smtpUsuario = "enviosmolflo@molinosflorencia.com.ar";  // Mi cuenta de correo
$smtpClave = "SMTPMolinoFlor23@";  // Mi contraseña

// Email donde se enviaran los datos cargados en el formulario de contacto
$emailDestino = "comercial@molflo.com.ar"; //"enviosmolflo@molinosflorencia.com.ar";

$mail = new PHPMailer();
/* $debug = '';
$mail->SMTPDebug = 2;
$mail->Debugoutput = function ($str, $level) {
    $GLOBALS['debug'] .= "$level: $str\n";
}; */
$mail->IsSMTP();
$mail->SMTPAuth = true;
$mail->Port = 465;
$mail->SMTPSecure = 'ssl';
$mail->IsHTML(true);
$mail->CharSet = "utf-8";


// VALORES A MODIFICAR //
$mail->Host = $smtpHost;
$mail->Username = $smtpUsuario;
$mail->Password = $smtpClave;

$mail->From = $email; // Email desde donde envío el correo.
$mail->FromName = $nombre;
$mail->AddAddress($emailDestino); // Esta es la dirección a donde enviamos los datos del formulario

$mail->Subject = "Cotización - Mensaje desde sitio web"; // Este es el titulo del email.
/* $mensajeHtml = nl2br($mensaje); */
//$mail->Body = "Nombre: " . $nombre . "<br />Apellido: " . $apellido . "<br />Direccion: " . $direccion . "<br />CP: " . $cp . "<br />Ciudad: " . $ciudad . "<br />Provincia: " . $provincia . "<br />Email: " . $email . "<br />Area de Interés: " . $interes . "<br />Mensaje: " . $mensaje; // Texto del email en formato HTML
$mail->Body = "Nombre: " . $nombre . "<br />Apellido: " . $apellido . "<br />Empresa: " . $empresa . "<br />CUIT: " . $cuit . "<br />Email: " . $email . "<br />CP: " . $cp . "<br />Ciudad: " . $ciudad . "<br />Provincia: " . $provincia . "<br />Telefono: " . $telefono . "<br />Celular: " . $celular . "<br />Productos: " . $productos; // Texto del email en formato HTML
//$mail->AltBody = "Nombre: " . $nombre . "\nApellido: " . $apellido . "\nDireccion: " . $direccion . "\nCP: " . $cp . "\nCiudad: " . $ciudad . "\nProvincia: " . $provincia . "\nEmail: " . $email . "\nArea de Interés: " . $interes . "\nMensaje: " . $mensaje;  // Texto sin formato HTML
$mail->AltBody = "Nombre: " . $nombre . "\nApellido: " . $apellido . "\nEmpresa: " . $empresa . "\nCUIT: " . $cuit . "\nEmail: " . $email . "\nCP: " . $cp . "\nCiudad: " . $ciudad . "\nProvincia: " . $provincia . "\nTelefono: " . $telefono . "\nCelular: " . $celular . "\nProductos: " . $productos;  // Texto sin formato HTML
// Adjuntar archivo al correo
//$mail->AddAttachment($rutaTemporal, $nombreArchivo, 'base64', 'application/octet-stream');
// FIN - VALORES A MODIFICAR //

//$estadoEnvio = $mail->Send();
/* echo $debug; */
/* if ($_SERVER["REQUEST_METHOD"] == "POST") { */
// Recorre todas las variables POST
/* echo "POST";
foreach ($_POST as $key => $value) {
    // Imprime el nombre de la variable y su valor
    echo $key . ': ' . $value . '<br>';
} */
/* } */

/* if ($estadoEnvio) {
    echo "El correo fue enviado correctamente.";
} else {
    echo "Ocurrió un error inesperado.";
} */
// Intenta enviar el correo y guarda el estado en la respuesta
if ($mail->Send()) {
    $response["status"] = "ok";
    $response["message"] = "El correo fue enviado correctamente.";
} else {
    $response["status"] = "error";
    $response["message"] = "Ocurrió un error inesperado al enviar el correo.";
    $response["error"] = $mail->ErrorInfo;
}

// Devuelve la respuesta en formato JSON
echo json_encode($response);
