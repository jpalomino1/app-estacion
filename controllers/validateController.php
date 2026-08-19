<?php

require_once 'models/User.php';

if(isset($_SESSION['id_usuario'])){

    header("Location: ?slug=panel");
    exit();

}

$mensaje = "";

if(isset($_GET['token_action'])){

    $token_action = $_GET['token_action'];

    $usuario = getUserByTokenAction($token_action);

    if($usuario){

        $db = dbConnect();

        mysqli_query($db,
            "UPDATE `Usuario`
            SET `activo` = 1,
                `token_action` = NULL,
                `active_date` = NOW(),
                `update_date` = NOW()
            WHERE `id` = ".$usuario[0]
        );

        $mensaje = "Usuario activado correctamente";

        header("Location: ?slug=login");
        exit();

    }else{

        $mensaje = "El token no corresponde a un usuario";

    }

}

require_once 'views/validate.php';

?>