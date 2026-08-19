<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión</title>
    <link rel="stylesheet" href="views/css/login.css">
</head>

<body>

    <h1>Iniciar sesión</h1>

    <?php if(isset($msg_error) && $msg_error != ""){ ?>
        <p><?php echo $msg_error; ?></p>
    <?php } ?>

    <form action="?slug=login" method="POST">

        <input
            type="email"
            name="txt_email"
            placeholder="Ingrese su correo"
            required
        >

        <input
            type="password"
            name="txt_password"
            placeholder="Ingrese su contraseña"
            required
        >

        <a href="?slug=recovery">¿Olvidaste tu contraseña?</a>

        <input
            type="submit"
            name="btn_iniciar"
            value="Acceder"
        >

    </form>

    <a href="?slug=register">¿No tienes una cuenta? Registrarse</a>

</body>
</html>