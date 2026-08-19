<?php

require_once 'models/User.php';

if(isset($_SESSION['id_usuario'])){

    header("Location: index.php?slug=landing");
    exit();

}


$mensaje = "";


if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $email = $_POST['email'];
    $nombres = $_POST['nombres'];
    $pass = $_POST['password'];
    $pass_repeat = $_POST['password_repeat'];


    if($pass != $pass_repeat){

        $mensaje = "Las contraseñas no coinciden";

    }else{

        $usuario = getUserByEmail($email);


        if($usuario){

            $mensaje = "El email ya corresponde a un usuario";

		}else{

            $token_action = newUser($email, $nombres, $pass);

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
            $mail->addAddress($email, $nombres);


            $mail->isHTML(true);

            $mail->Subject = "Activá tu cuenta - App Estacion";

            $link = "https://mattprofe.com.ar/alumno/11862/app-estacion/index.php?slug=validate&token_action=".$token_action;

            $cuerpo_email = '

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido a App Estación</title>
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
            padding:40px 30px;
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
                ⛽
            </div>

            <h1 style="
                margin:0;
                font-size:26px;
                font-weight:700;
                letter-spacing:0.3px;
                color:#ffffff;
            ">
                ¡Bienvenido a App Estación!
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
                Hola <span style="color:#93c5fd;">'.$nombres.'</span>,
            </p>

            <p style="
                margin:0 0 16px 0;
                font-size:15px;
                line-height:1.7;
                color:#cbd5e1;
            ">
                ¡Gracias por registrarte en
                <strong style="color:#93c5fd;">App Estación</strong>!
                Estamos muy contentos de tenerte con nosotros.
            </p>

            <p style="
                margin:0 0 16px 0;
                font-size:15px;
                line-height:1.7;
                color:#cbd5e1;
            ">
                Solo falta un paso para activar tu cuenta y comenzar
                a disfrutar de nuestros servicios.
            </p>

            <div style="
                margin:32px 0;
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
                    color:#e2e8f0;
                    font-size:15px;
                    line-height:1.6;
                ">
                    Activá tu cuenta haciendo click en el siguiente botón:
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
                    Activar mi cuenta
                </a>

            </div>

            <div style="
                height:1px;
                background:rgba(255,255,255,0.08);
                margin:32px 0;
            "></div>

            <p style="
                margin:0 0 8px 0;
                font-size:13px;
                font-weight:600;
                color:#94a3b8;
            ">
                Si el botón no funciona, copiá y pegá este enlace en tu navegador:
            </p>

            <div style="
                background:rgba(15,23,42,0.7);
                border:1px dashed rgba(148,163,184,0.35);
                padding:12px 16px;
                border-radius:10px;
                word-break:break-all;
                font-size:13px;
                color:#60a5fa;
            ">
                '.$link.'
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
            © App Estación. Todos los derechos reservados.
        </div>

    </div>

</body>

</html>

            ';

            $mail->Body = $cuerpo_email;
            $mail->send();

            $mensaje = "Usuario registrado correctamente";

        }

    }

}


require_once 'views/register.php';

?>