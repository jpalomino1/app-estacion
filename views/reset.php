<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restablecer contraseña</title>
    <link rel="stylesheet" href="views/css/reset.css">
</head>

<body>

    <h1>Restablecer contraseña</h1>

    <?php if($usuario){ ?>

        <form method="POST">

            <label>Nueva contraseña</label>
            <input type="password" name="password">

            <br><br>

            <label>Repetir contraseña</label>
            <input type="password" name="password_repeat">

            <br><br>

            <button type="submit" name="btn_reset">Restablecer contraseña</button>

        </form>

    <?php }else{ ?>

        <h2><?php echo $mensaje; ?></h2>

    <?php } ?>

</body>

</html>