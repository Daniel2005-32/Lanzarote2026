<?php

    require "peliculas.php";

    define('CATEGORIA', $_GET['categoria'] ?? '');

    $tipos_categoria = [
        'Fantasía' => 'Fantasía',
        'Ciencia Ficción' => 'Ciencia Ficción',
        'Animacion' => 'Animación',
        'Deporte' => 'Deporte',
        'Accion' => 'Accion',
        'Suspense' => 'Suspense'
    ];

    $listado_tarjetas_peliculas = '';
    foreach($peliculas as $indice_pelicula => $pelicula)
    {
        if (CATEGORIA == '' || CATEGORIA == $pelicula['genero'])
        {
            $descripcion = "Su directores son " . $pelicula['director'].' '. 
                           "Su año de publicacion es " . $pelicula['anio'].' '. 
                           "y su genero es " . $pelicula['genero'];

            $listado_tarjetas_peliculas .= "

                <div class=\"col-4\">

                    <div class=\"card\">
                        <img src=\"{$pelicula['poster']}\" class=\"card-img-top\" alt=\"...\">
                        <div class=\"card-body\">
                            <h5 class=\"card-title\">{$pelicula['titulo']}</h5>
                            <p class=\"card-text\">{$descripcion}</p>
                            <!-- 👇 Aquí se cambia para que redirija con el ID -->
                            <a href=\"peliculas.php?id={$indice_pelicula}\" class=\"btn btn-primary\">Ver más</a>
                        </div>
                    </div>
                </div>
            ";
        }
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h1>Catálogo de Películas</h1>

    <form method="GET" action="catalogo.php" class="mb-4">
        <label for="categoria">Filtrar por género:</label>
        <select name="categoria" id="categoria" class="form-select" style="width: 300px; display:inline-block;">
            <option value="">Todos</option>
            <?php foreach ($tipos_categoria as $codigo => $nombre) { ?>
                <option value="<?php echo $codigo; ?>" <?php if (CATEGORIA == $codigo) echo "selected"; ?>>
                    <?php echo $nombre; ?>
                </option>
            <?php } ?>
        </select>
        <button type="submit" class="btn btn-success">Buscar</button>
    </form>

    <div class="row">
        <?php echo $listado_tarjetas_peliculas; ?>
    </div>
</body>
</html>
