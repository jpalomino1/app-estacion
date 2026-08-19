<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Recuperar contraseña</title>
    <link rel="stylesheet" href="views/css/recovery.css">
</head>

<body>

    <h1>Recuperar contraseña</h1>

    <?php if($mensaje != ""){ ?>

        <p><?php echo $mensaje; ?></p>

    <?php } ?>

    <?php if(!isset($_POST["btn_recuperar"]) || !$usuario){ ?>

        <form method="POST">

            <label>Email:</label>

            <input type="email" name="txt_email" required>

            <button type="submit" name="btn_recuperar">
                Recuperar contraseña
            </button>

        </form>

    <?php } ?>

    <br>

    <a href="?slug=login">
        Volver al login
    </a>

    <br>

    <a href="?slug=register">
        Registrarse
    </a>

</body>

</html>