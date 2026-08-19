<?php

require_once 'models/User.php';

if(isset($_SESSION['id_usuario'])){

    header("Location: ?slug=panel");
    exit();

}

$mensaje = "";
$usuario = false;

if(isset($_GET['token_action'])){

    $token_action = $_GET['token_action'];

    $usuario = getUserByTokenAction($token_action);

    if($usuario){

        if(isset($_POST["btn_reset"])){

            $pass = $_POST["password"];
            $pass_repeat = $_POST["password_repeat"];

            if($pass != $pass_repeat){

                $mensaje = "Las contraseñas no coinciden";

            }else{

                $db = dbConnect();

                $pass = md5(APP_TOKEN.$pass.APP_NAME);

                mysqli_query($db,
                    "UPDATE `Usuario`
                    SET `password` = '".$pass."',
                        `token_action` = NULL,
                        `recupero` = 0,
                        `bloqueado` = 0,
                        `update_date` = NOW()
                    WHERE `id` = ".$usuario[0]
                );

                $ip = $_SERVER['REMOTE_ADDR'];
                $sistema = $_SERVER['HTTP_USER_AGENT'];

                require_once 'assets/mp-mailer/credenciales.php';
                require_once 'assets/mp-mailer/Mailer/src/PHPMailer.php';
                require_once 'assets/mp-mailer/Mailer/src/SMTP.php';
                require_once 'assets/mp-mailer/Mailer/src/Exception.php';

                $mail = new PHPMailer\PHPMailer\PHPMailer();

                $mail->isSMTP();
                $mail->SMTPDebug = 0;
                $mail->Host = HOST;
                $mail->Port = PORT;
                $mail->SMTPAuth = SMTP_AUTH;
                $mail->SMTPSecure = SMTP_SECURE;
                $mail->Username = REMITENTE;
                $mail->Password = PASSWORD;

                $mail->setFrom(REMITENTE, NOMBRE);
                $mail->addAddress($usuario[2], $usuario[3]);

                $mail->isHTML(true);

                $mail->Subject = "Contraseña restablecida - App Estacion";

                $link = "https://mattprofe.com.ar/alumno/11862/app-estacion/index.php?slug=blocked&token=".$usuario[1];

                $cuerpo_email = '

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contraseña restablecida - App Estación</title>
</head>

<body style="
    margin:0;
    padding:40px 20px;
    background:#020617;
    font-family:system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
    color:#ffffff;
">

    <div style="
        width:100%;
        max-width:600px;
        margin:0 auto;
        background:rgba(255,255,255,0.04);
        border:1px solid rgba(255,255,255,0.10);
        border-radius:18px;
        overflow:hidden;
        box-shadow:0 20px 60px rgba(0,0,0,0.6);
    ">

        <div style="
            background:linear-gradient(135deg,#1e3a8a,#2563eb);
            padding:35px 30px;
            text-align:center;
            color:#ffffff;
        ">

            <div style="
                width:56px;
                height:56px;
                background:rgba(255,255,255,0.15);
                border:1px solid rgba(255,255,255,0.15);
                border-radius:14px;
                margin:0 auto 16px auto;
                line-height:56px;
                font-size:28px;
            ">
                🔐
            </div>

            <h1 style="
                margin:0;
                font-size:26px;
                font-weight:700;
                letter-spacing:0.3px;
                color:#ffffff;
            ">
                Contraseña restablecida
            </h1>

        </div>

        <div style="
            padding:40px 36px;
        ">

            <p style="
                margin:0 0 14px 0;
                font-size:18px;
                font-weight:600;
                color:#ffffff;
            ">
                Hola <span style="color:#93c5fd;">'.$usuario[3].'</span>,
            </p>

            <p style="
                margin:0 0 24px 0;
                font-size:15px;
                line-height:1.7;
                color:#cbd5e1;
            ">
                Tu contraseña de
                <strong style="color:#93c5fd;">App Estación</strong>
                fue restablecida correctamente.
            </p>

            <div style="
                margin:25px 0;
                padding:20px;
                background:linear-gradient(
                    135deg,
                    rgba(59,130,246,0.15),
                    rgba(147,197,253,0.08)
                );
                border:1px solid rgba(255,255,255,0.10);
                border-radius:14px;
            ">

                <p style="
                    margin:0 0 12px 0;
                    color:#e2e8f0;
                    font-size:15px;
                ">
                    <strong style="color:#93c5fd;">IP:</strong>
                    '.$ip.'
                </p>

                <p style="
                    margin:0;
                    color:#e2e8f0;
                    font-size:15px;
                    line-height:1.6;
                ">
                    <strong style="color:#93c5fd;">
                        Sistema operativo y navegador:
                    </strong>
                    '.$sistema.'
                </p>

            </div>

            <p style="
                margin:25px 0;
                font-size:15px;
                line-height:1.7;
                color:#cbd5e1;
            ">
                Si no fuiste vos, podés bloquear tu cuenta haciendo click
                en el siguiente botón:
            </p>

            <div style="
                text-align:center;
                margin:30px 0;
            ">

                <a href="'.$link.'" style="
                    display:inline-block;
                    padding:14px 28px;
                    background:linear-gradient(135deg,#3b82f6,#1d4ed8);
                    color:#ffffff;
                    text-decoration:none;
                    border-radius:12px;
                    font-weight:600;
                    font-size:15px;
                    letter-spacing:0.4px;
                    box-shadow:0 10px 25px rgba(59,130,246,0.3);
                ">
                    No fui yo, bloquear cuenta
                </a>

            </div>

        </div>

        <div style="
            background:rgba(15,23,42,0.65);
            padding:24px 36px;
            text-align:center;
            border-top:1px solid rgba(255,255,255,0.08);
            font-size:13px;
            color:#64748b;
        ">
            App Estación · Sistema de seguridad
        </div>

    </div>

</body>

</html>

                ';

                $mail->Body = $cuerpo_email;

                $mail->send();

                header("Location: ?slug=login");
                exit();

            }

        }

    }else{

        $mensaje = "El token no corresponde a un usuario";

    }

}else{

    $mensaje = "El token no corresponde a un usuario";

}

require_once 'views/reset.php';

?>