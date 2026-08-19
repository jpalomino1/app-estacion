<?php

require_once 'models/User.php';

$mensaje = "";

if(isset($_GET['token'])){

    $token = $_GET['token'];

    $usuario = getUserByToken($token);

    if($usuario){

        $token_action = blockUser($usuario[0]);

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

        $mail->Subject = "Usuario bloqueado - App Estacion";

        $link = "https://mattprofe.com.ar/alumno/11862/app-estacion/index.php?slug=reset&token_action=".$token_action;

        $cuerpo_email = '

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuario bloqueado - App Estaci&oacute;n</title>
</head>

<body style="
    margin:0;
    padding:40px 20px;
    background:#020617;
    font-family:system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
    color:#e2e8f0;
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
                🔒
            </div>

            <h1 style="
                margin:0;
                font-size:26px;
                font-weight:700;
                letter-spacing:0.3px;
                color:#ffffff;
            ">
                Usuario bloqueado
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
                margin:0 0 20px 0;
                font-size:15px;
                line-height:1.7;
                color:#cbd5e1;
            ">
                Tu usuario de
                <strong style="color:#93c5fd;">App Estaci&oacute;n</strong>
                ha sido bloqueado.
            </p>

            <div style="
                margin:25px 0;
                padding:22px;
                background:linear-gradient(
                    135deg,
                    rgba(59,130,246,0.15),
                    rgba(147,197,253,0.08)
                );
                border:1px solid rgba(255,255,255,0.10);
                border-radius:14px;
                text-align:center;
            ">

                <p style="
                    margin:0 0 18px 0;
                    color:#cbd5e1;
                    font-size:15px;
                    line-height:1.6;
                ">
                    Para cambiar tu contrase&ntilde;a y recuperar el acceso
                    a tu cuenta, utiliz&aacute; el siguiente bot&oacute;n:
                </p>

                <a href="'.$link.'" style="
                    display:inline-block;
                    background:linear-gradient(135deg,#3b82f6,#1d4ed8);
                    color:#ffffff;
                    text-decoration:none;
                    padding:14px 30px;
                    border-radius:12px;
                    font-weight:600;
                    font-size:15px;
                    letter-spacing:0.4px;
                    box-shadow:0 10px 25px rgba(59,130,246,0.3);
                ">
                    Cambiar contrase&ntilde;a
                </a>

            </div>

            <div style="
                height:1px;
                background:rgba(255,255,255,0.08);
                margin:32px 0;
            "></div>

            <p style="
                margin:0;
                font-size:13px;
                line-height:1.6;
                color:#64748b;
                text-align:center;
            ">
                App Estaci&oacute;n &middot; Sistema de seguridad
            </p>

        </div>

        <div style="
            background:rgba(15,23,42,0.65);
            padding:24px 36px;
            text-align:center;
            border-top:1px solid rgba(255,255,255,0.08);
            font-size:13px;
            color:#64748b;
        ">
            &copy; App Estaci&oacute;n. Todos los derechos reservados.
        </div>

    </div>

</body>

</html>

        ';

        $mail->Body = $cuerpo_email;

        $mail->send();

        $mensaje = "usuario bloqueado, revise su correo electrónico";

    }else{

        $mensaje = "El token no corresponde a un usuario";

    }

}else{

    $mensaje = "El token no corresponde a un usuario";

}

require_once 'views/blocked.php';

?>