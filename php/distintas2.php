<?php
$link = mysqli_connect("localhost", "root", "") or die('No se pudo conectar: ' . mysqli_error($link));
$db = mysqli_select_db($link, "formulario") or die('No se pudo seleccionar la base de datos');

// Volcamos en variables cada uno de los campos que queremos almacenar en la base de datos
$nombre = $_POST ['nombre'] ;
$edad = $_POST['edad']; 
$localizacion = $_POST['localizacion'] ;
$provincia = $_POST['provincia'];
$privacidad = $_POST['privacidad'];
$si = $_POST['si'];

$consulta = "INSERT INTO distintas2 (nombre, edad, localizacion, provincia, privacidad, si)
VALUES ('$nombre', '$edad', '$localizacion', '$provincia', '$privacidad', '$si')";

// Si queremos visualizar la consulta que se envía al servidor pondremos:
echo "----------------------" . $consulta . "--";

mysqli_query($link, $consulta) or die ("<h3> Error al insertar en la tabla </h3>");

// Si queremos encriptar la contraseña podemos utilizar la función md5(variable donde se almacena)
echo "¡Gracias! Hemos recibido sus datos.\n";
?>