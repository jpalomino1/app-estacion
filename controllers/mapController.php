<?php

require_once 'models/User.php';

if(!isset($_SESSION['id_usuario'])){

    header("Location: ?slug=panel");
    exit();

}

$usuario = getUserById($_SESSION['id_usuario']);

if($usuario[3] != "admin-estacion"){

    header("Location: ?slug=panel");
    exit();

}

$tpl = loadTPL("map");

printTPL($tpl);

?>