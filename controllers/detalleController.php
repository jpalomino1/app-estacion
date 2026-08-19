<?php

if(!isset($_SESSION['id_usuario'])){

    header("Location: ?slug=login");
    exit();

}

// levanta una vista y la coloca en memoria
$tpl = loadTPL("detalle");

// muestra
printTPL($tpl);

?>