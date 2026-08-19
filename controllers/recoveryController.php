<?php

require_once 'models/User.php';

if(isset($_SESSION['id_usuario'])){

    header("Location: ?slug=panel");
    exit();

}

$mensaje = "";

if(isset($_POST["btn_recuperar"])){

    $usuario = getUserByEmail($_POST["txt_email"]);

    if($usuario){

        $token_action = md5(APP_TOKEN.$usuario[0].time().APP_NAME);

        $db = dbConnect();

        mysqli_query($db,
            "UPDATE `Usuario`
            SET `recupero` = 1,
                `token_action` = '".$token_action."',
                `recover_date` = NOW(),
                `update_date` = NOW()
            WHERE `id` = ".$usuario[0]
        );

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

        $mail->Subject = "Restablecimiento de contraseña - App Estacion";

        $link = "https://mattprofe.com.ar/alumno/11862/app-estacion/index.php?slug=reset&token_action=".$token_action;

        $cuerpo_email = '

       <!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restablecimiento de contraseña</title>
</head>

<body style="
    margin:0;
    padding:0;
    background:#020617;
    font-family:system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
    color:#ffffff;
">

    <div style="
        width:100%;
        padding:40px 0;
        background:radial-gradient(circle at top, #0f172a, #020617);
    ">

        <div style="
            width:90%;
            max-width:600px;
            margin:0 auto;
            background:rgba(255,255,255,0.04);
            border:1px solid rgba(255,255,255,0.10);
            border-radius:18px;
            padding:35px;
            box-shadow:0 20px 60px rgba(0,0,0,0.6);
        ">

            <h1 style="
                margin:0 0 10px 0;
                font-size:30px;
                font-weight:700;
                letter-spacing:0.5px;
                color:#ffffff;
            ">
                Restablecimiento de contraseña
            </h1>

            <div style="
                width:60px;
                height:3px;
                margin-bottom:25px;
                background:linear-gradient(135deg,#3b82f6,#1d4ed8);
                border-radius:5px;
            "></div>

            <p style="
                color:#e2e8f0;
                font-size:16px;
                line-height:1.7;
            ">
                Hola <strong style="color:#93c5fd;">'.$usuario[3].'</strong>,
            </p>

            <p style="
                color:#cbd5e1;
                font-size:16px;
                line-height:1.7;
            ">
                Se inició el proceso de restablecimiento de contraseña
                para tu usuario de
                <strong style="color:#93c5fd;">App Estación</strong>.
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
                    margin:0;
                    color:#cbd5e1;
                    font-size:15px;
                    line-height:1.6;
                ">
                    Para continuar con el proceso y establecer una nueva
                    contraseña, utilizá el siguiente botón.
                </p>

            </div>

            <div style="
                text-align:center;
                margin:30px 0;
            ">

                <a href="'.$link.'" style="
                    display:inline-block;
                    padding:13px 24px;
                    background:linear-gradient(135deg,#3b82f6,#1d4ed8);
                    color:#ffffff;
                    text-decoration:none;
                    border-radius:12px;
                    font-weight:600;
                    letter-spacing:0.5px;
                    box-shadow:0 10px 25px rgba(59,130,246,0.3);
                ">
                    Restablecer contraseña
                </a>

            </div>

            <p style="
                margin-top:30px;
                padding-top:20px;
                border-top:1px solid rgba(255,255,255,0.08);
                color:#64748b;
                font-size:13px;
                line-height:1.6;
                text-align:center;
            ">
                App Estación · Recuperación de cuenta
            </p>

        </div>

    </div>

</body>

</html>

        ';

        $mail->Body = $cuerpo_email;

        $mail->send();

        $mensaje = "Revise su correo electrónico para restablecer su contraseña";

    }else{

        $mensaje = "El email no se encuentra registrado";

    }

}

require_once 'views/recovery.php';

?>