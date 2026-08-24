<?php

if(!isset($_SESSION['id_usuario'])){

    header("Location: ?slug=login");
    exit();

}

$ip = $_SERVER['REMOTE_ADDR'];

$navegador = $_SERVER['HTTP_USER_AGENT'];

$sistema = $_SERVER['HTTP_USER_AGENT'];

// consultamos la info de la ip
$url = "http://ipwho.is/".$ip;

$respuesta = file_get_contents($url);

$datos = json_decode($respuesta, true);

// obtenemos los datos de ubi
$latitud = $datos["latitude"];
$longitud = $datos["longitude"];
$pais = $datos["country"];

// generamos el token
$token = md5(APP_TOKEN.$ip.APP_NAME);

// guardamos la info en tracker
// guardamos la información en tracker
$query = "INSERT INTO tracker
(token, ip, latitud, longitud, pais, navegador, sistema, add_date)
VALUES
('$token', '$ip', '$latitud', '$longitud', '$pais', '$navegador', '$sistema', NOW())";

$db = dbConnect();

mysqli_query($db, $query);
// levanta una vista y la coloca en memmoria
$tpl = loadTPL("panel");

// muestra
printTPL($tpl);

?>