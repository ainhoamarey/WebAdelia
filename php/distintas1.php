
<?php
$link = mysqli_connect("localhost", "root", "") or die('No se pudo conectar: ' . mysqli_error($link));
$db = mysqli_select_db($link, "formulario") or die('No se pudo seleccionar la base de datos');

// Volcamos en variables cada uno de los campos que queremos almacenar en la base de datos
$galletas =$_POST['galletas'] ;
$bombones =$_POST['bombones']; 
$snack =$_POST['snack'] ;
$opinion = $_POST['opinion'];
$sabor = $_POST['sabor'];
$precio = $_POST['precio']; 
$si = $_POST['si_no'];
$email = $_POST['email'];
$colorCaja = $_POST['colorCaja']; 

$consulta = "INSERT INTO diferentes1 (galletas, bombones, snack, opinion, sabor, precio, si_no, email, colorCaja)
VALUES ('$galletas', '$bombones', '$snack', '$opinion', '$sabor', '$precio', '$si', '$email', '$colorCaja')";

// Si queremos visualizar la consulta que se envía al servidor pondremos:
echo "----------------------" . $consulta . "--";

mysqli_query($link, $consulta) or die ("<h3> Error al insertar en la tabla </h3>");

// Si queremos encriptar la contraseña podemos utilizar la función md5(variable donde se almacena)
echo "¡Gracias! Hemos recibido sus datos.\n";
?>
