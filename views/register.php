<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrarse </title>
    <link rel="stylesheet" href="views/css/register.css">
</head>

<body>

    <h1>Registrarse</h1>

<?php if(isset($mensaje)){ ?>
    <p><?php echo $mensaje; ?></p>
<?php } ?>


    <form method="POST" action="index.php?slug=register" id="formRegister">
        <?php if(isset($token_action)){ ?>
    <input type="hidden" id="token_action" value="<?php echo $token_action; ?>">
<?php } ?>

        <label for="nombres">Nombres:</label>
        <input type="text" name="nombres" id="nombres" required>

        <br><br>

        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required>

        <br><br>

        <label for="password">Contraseña:</label>
        <input type="password" name="password" id="password" required>

        <br><br>

        <label for="password_repeat">Repetir contraseña:</label>
        <input type="password" name="password_repeat" id="password_repeat" required>

        <br><br>

        <button type="submit">Registrarse</button>

    </form>

    <br>

    <a href="index.php?slug=login">¿Ya tienes una cuenta? Iniciar sesión</a>

</body>
<script src="views/js/register.js"></script></html>