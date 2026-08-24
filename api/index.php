<?php

require_once("../config.php");
require_once("../models/DBAbstrac.php");

if(isset($_GET["list-clients-location"])){

    $query = "SELECT ip, latitud, longitud, COUNT(*) AS accesos
              FROM tracker
              GROUP BY ip, latitud, longitud";
              // esta query lo que hace es agrupar a todo los reggistros que sean con misma ip lat y long
    $clientes = dbQuery($query);
    // aca lo que hacemos es crear un array vacio asi dsp lo hacmos el json que va a devolver lo de la api
    $response = array();

    foreach($clientes as $cliente){

        $response[] = array(
            "ip" => $cliente[0],
            "latitud" => $cliente[1],
            "longitud" => $cliente[2],
            "accesos" => $cliente[3]
        );

    }
    // aca indicamos que tiene fromaro json
    header("Content-Type: application/json");
    // eesto muestra el res en el navegador
    echo json_encode($response);
}

?>