<?php

require_once 'models/User.php';

if(isset($_SESSION['id_usuario'])){

    $usuario = getUserById($_SESSION['id_usuario']);

    if($usuario[3] == "admin-estacion"){

        header("Location: ?slug=administrator");
        exit();

    }else{

        header("Location: ?slug=panel");
        exit();

    }

}

$msg_error = "";
if(isset($_POST["btn_iniciar"])){

    $usuario = getUserByEmail($_POST["txt_email"]);

    if($usuario){

        if($usuario[5] == 0){

            $msg_error = "Su usuario aún no se ha validado, revisa tu principal";

        }elseif($usuario[6] == 1 || $usuario[7] == 1){

            $msg_error = "Su usuario esta bloqueado, revise su casilla de correo";

        }else{

            $pass = md5(APP_TOKEN.$_POST["txt_password"].APP_NAME);

            if($usuario[4] == $pass){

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

                $mail->Subject = "Inicio de sesión - App Estacion";

                $link = "https://mattprofe.com.ar/alumno/11862/app-estacion/index.php?slug=blocked&token=".$usuario[1];

                $cuerpo_email = '

            <!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio de sesión - App Estación</title>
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
                Inicio de sesión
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
                Se ha iniciado sesión en tu usuario de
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
                color:#cbd5e1;
                font-size:16px;
                line-height:1.7;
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
                    padding:13px 24px;
                    background:linear-gradient(135deg,#3b82f6,#1d4ed8);
                    color:#ffffff;
                    text-decoration:none;
                    border-radius:12px;
                    font-weight:600;
                    letter-spacing:0.5px;
                    box-shadow:0 10px 25px rgba(59,130,246,0.3);
                ">
                    No fui yo, bloquear cuenta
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
                App Estación · Sistema de seguridad
            </p>

        </div>

    </div>

</body>

</html>

                ';

                $mail->Body = $cuerpo_email;

                $mail->send();

                $_SESSION['id_usuario'] = $usuario[0];

                if($usuario[3] == "admin-estacion"){

                    header("Location: ?slug=administrator");
                    exit();

                }else{

                    header("Location: ?slug=panel");
                    exit();

                }
            }else{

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

                $mail->Subject = "Intento de inicio de sesión - App Estacion";

                $link = "https://mattprofe.com.ar/alumno/11862/app-estacion/index.php?slug=blocked&token=".$usuario[1];

                $cuerpo_email = '

                <!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Intento de inicio de sesión</title>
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
                Intento de inicio de sesión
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
                Se intentó iniciar sesión en tu usuario de <strong style="color:#93c5fd;">App Estación</strong>
                utilizando una contraseña incorrecta.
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
                color:#cbd5e1;
                font-size:16px;
                line-height:1.7;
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
                    padding:13px 24px;
                    background:linear-gradient(135deg,#3b82f6,#1d4ed8);
                    color:#ffffff;
                    text-decoration:none;
                    border-radius:12px;
                    font-weight:600;
                    letter-spacing:0.5px;
                    box-shadow:0 10px 25px rgba(59,130,246,0.3);
                ">
                    No fui yo, bloquear cuenta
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
                App Estación · Sistema de seguridad
            </p>

        </div>

    </div>

</body>

</html>

                ';

                $mail->Body = $cuerpo_email;

                $mail->send();

                $msg_error = "Credenciales no validas";

            }

        }

    }else{

        $msg_error = "Credenciales no validas";

    }

}

require_once 'views/login.php';

?>