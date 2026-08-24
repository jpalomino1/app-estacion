<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Mapa de clientes</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <style>

        html, body {
            height: 100%;
            margin: 0;
        }

        #map {
            width: 100%;
            height: 100%;
        }

        #volver {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 1000;
            padding: 10px 15px;
            background: white;
            color: black;
            text-decoration: none;
            border-radius: 5px;
        }

    </style>

</head>

<body>

    <a id="volver" href="?slug=administrator">Volver</a>

    <div id="map"></div>

    <script>

        const map = L.map('map').setView([-27.4692131, -58.8306349], 2);

        const tiles = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19
        }).addTo(map);

        loadTracker().then(info => {

            info.forEach(fila => {

                let latitud = fila["latitud"];
                let longitud = fila["longitud"];
                let accesos = fila["accesos"];
                let ip = fila["ip"];

                const marker = L.marker([latitud, longitud]).addTo(map)
                    .bindPopup(
                        "IP: " + ip +
                        "<br>Accesos: " + accesos
                    );

            });

        });

        async function loadTracker(){

            const response = await fetch("api/?list-clients-location");

            const data = await response.json();

            return data;

        }

    </script>

</body>

</html>