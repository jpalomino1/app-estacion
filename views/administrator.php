<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Administrator</title>

    <link rel="stylesheet" href="views/css/administrator.css">

</head>

<body>

    <div class="container">

        <h1 class="titulo">
            Administrador
        </h1>

        <p class="subtitulo">
            Panel de administración de App Estación
        </p>

        <div class="caracteristicas">

            <div class="card-info">

                <h2>Usuarios registrados</h2>

                <p class="numero">
                    {usuarios}
                </p>

            </div>

            <div class="card-info">

                <h2>Clientes</h2>

                <p class="numero">
                    {clientes}
                </p>

            </div>

        </div>

        <div class="acciones">

            <a class="btn" href="?slug=map">
                Mapa de clientes
            </a>

            <a class="btn btn-salir" href="?slug=logout">
                Cerrar sesión
            </a>

        </div>

    </div>

</body>

</html>