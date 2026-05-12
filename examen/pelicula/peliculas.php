<?php

    $peliculas = [
        [
            "titulo" => "El Señor de los Anillos: La Comunidad del Anillo",
            "director" => "Peter Jackson",
            "anio" => 2001,
            "genero" => "Fantasía",
            "poster" => "imagenes/El señor de los anillos.jpg",
        ],
        [
            "titulo" => "Inception",
            "director" => "Christopher Nolan",
            "anio" => 2010,
            "genero" => "Ciencia Ficción",
            "poster" => "imagenes/inception.jpg",
        ],
        [
            "titulo" => "Super mario bros: La pelicula",
            "director" => "Aaron Horvath y Michael Jelenic",
            "anio" => 2023,
            "genero" => "Animacion",
            "poster" => "imagenes/mario bros.jpg",
        ],
        [
            "titulo" => "Inazuma Eleven, La amenaza del ogro",
            "director" => "Yoshikazu Miyao",
            "anio" => 2010,
            "genero" => "Deporte",
            "poster" => "imagenes/Inzauma Eleven.jpg",
        ],
        [
            "titulo" => "Avengers: Endgame",
            "director" => "Anthony y Joe Ruso",
            "anio" => 2019,
            "genero" => "Accion",
            "poster" => "imagenes/Endgame.webp",
        ],
        [
            "titulo" => "Overlord: The sacred kingdom",
            "director" => "Julius Avery",
            "anio" => 2024,
            "genero" => "Suspense",
            "poster" => "imagenes/Overlord.webp",
        ],
    ];


    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        if (isset($peliculas[$id])) {
            $pelicula = $peliculas[$id];
            $descripcion = "Su director es " . $pelicula['director'] . 
                           ", su año de publicación es " . $pelicula['anio'] . 
                           " y su género es " . $pelicula['genero'];
            ?>
            <!DOCTYPE html>
            <html lang="es">
            <head>
                <meta charset="UTF-8">
                <title><?php echo $pelicula['titulo']; ?></title>
                <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            </head>
            <body class="container mt-4">
                <div class="card" style="width: 30rem; margin:auto;">
                    <img src="<?php echo $pelicula['poster']; ?>" class="card-img-top" alt="Poster">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $pelicula['titulo']; ?></h5>
                        <p class="card-text"><?php echo $descripcion; ?></p>
                        <a href="catalogo.php" class="btn btn-secondary">Volver al catálogo</a>
                    </div>
                </div>
            </body>
            </html>
            <?php
            exit;
        } else {
            echo "Película no encontrada.";
            exit;
        }
    }
?>










