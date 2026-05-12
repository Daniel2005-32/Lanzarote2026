<?php
if (Campo::val('oper') == 'alta' && !defined('BOTON_ENVIAR_LIBRO'))
    define('BOTON_ENVIAR_LIBRO',"<button onclick=\"fetchJSON('/?seccion=biblioteca&oper=alta&modo=ajax','formulario');return false\" class=\"btn btn-primary\">". Idioma::lit('enviaralta')."</button>");

if (Campo::val('modo') == 'ajax' && !defined('BOTON_ENVIAR_LIBRO'))
    define('BOTON_ENVIAR_LIBRO',"<button onclick=\"fetchJSON('/?seccion=biblioteca&oper=".Campo::val('oper')."&id=". Campo::val('id') ."&modo=ajax','formulario');return false\" class=\"btn btn-primary\">". Idioma::lit('enviar'.Campo::val('oper'))."</button>");

class BibliotecaController
{
    static $titulo, $autor, $isbn, $genero, $anio, $editorial, $paginas, $prestado, $ubicacion, $id, $oper, $paso;

    static function pintar()
    {
        $contenido = '';
        self::inicializacion_campos();

        switch(Campo::val('oper'))
        {
            case 'cons': $contenido = self::cons(); break;
            case 'modi': $contenido = self::modi(); break;
            case 'baja': $contenido = self::baja(); break;
            case 'alta': $contenido = self::alta(); break;
            default:     $contenido = self::listado(); break;
        }

        $h1cabecera = (Campo::val('modo') != 'ajax') ? "<h1>" . Idioma::lit('biblioteca') . "</h1>" : '';

        return "
        <div class=\"container mt-4\">
            <section class=\"page-section\" id=\"formulario\">
                {$h1cabecera}
                {$contenido}
            </section>
        </div>";
    }

    static function inicializacion_campos()
    {
        self::$id        = new Hidden(['nombre' => 'id']);
        self::$oper      = new Hidden(['nombre' => 'oper']);
        self::$paso      = new Hidden(['nombre' => 'paso']);
        self::$titulo    = new Text(['nombre' => 'titulo', 'placeholder' => 'Título del libro']);
        self::$autor     = new Text(['nombre' => 'autor', 'placeholder' => 'Autor']);
        self::$isbn      = new Text(['nombre' => 'isbn', 'placeholder' => 'ISBN']);
        self::$genero    = new Text(['nombre' => 'genero', 'placeholder' => 'Género']);
        self::$anio      = new Text(['nombre' => 'anio_publicacion', 'placeholder' => 'Año']);
        self::$editorial = new Text(['nombre' => 'editorial', 'placeholder' => 'Editorial']);
        self::$paginas   = new Text(['nombre' => 'paginas', 'placeholder' => 'Páginas']);
        self::$ubicacion = new Text(['nombre' => 'ubicacion', 'placeholder' => 'Ubicación en estantería']);
        
        // Select para prestado
        self::$prestado  = new Select(['nombre' => 'prestado', 'options' => [0 => 'Disponible', 1 => 'Prestado']]);

        Formulario::cargar_elemento(self::$id);
        Formulario::cargar_elemento(self::$oper);
        Formulario::cargar_elemento(self::$paso);
        Formulario::cargar_elemento(self::$titulo);
        Formulario::cargar_elemento(self::$autor);
        Formulario::cargar_elemento(self::$isbn);
        Formulario::cargar_elemento(self::$genero);
        Formulario::cargar_elemento(self::$anio);
        Formulario::cargar_elemento(self::$editorial);
        Formulario::cargar_elemento(self::$paginas);
        Formulario::cargar_elemento(self::$prestado);
        Formulario::cargar_elemento(self::$ubicacion);
    }

    static function formulario($boton_enviar='',$mensaje_exito='',$disabled='')
    {
        Formulario::disabled($disabled);
        Campo::val('paso','1');
        return Formulario::pintar('/biblioteca/', $boton_enviar, $mensaje_exito);
    }

    static function listado()
    {
        $libro = new Libro();
        $libros = $libro->get_rows(['wheremayor' => ['fecha_baja' => date('Ymd')]]);

        $rows = '';
        foreach($libros as $l) {
            $botones = "
                <a onclick=\"fetchJSON('/?seccion=biblioteca&oper=cons&id={$l['id']}&modo=ajax')\" data-bs-toggle=\"modal\" data-bs-target=\"#ventanaModal\" class=\"btn btn-sm btn-secondary\"><i class=\"bi bi-search\"></i></a>
                <a onclick=\"fetchJSON('/?seccion=biblioteca&oper=modi&id={$l['id']}&modo=ajax')\" data-bs-toggle=\"modal\" data-bs-target=\"#ventanaModal\" class=\"btn btn-sm btn-primary\"><i class=\"bi bi-pencil-square\"></i></a>
                <a onclick=\"fetchJSON('/?seccion=biblioteca&oper=baja&id={$l['id']}&modo=ajax')\" data-bs-toggle=\"modal\" data-bs-target=\"#ventanaModal\" class=\"btn btn-sm btn-danger\"><i class=\"bi bi-trash\"></i></a>
            ";
            $estado = $l['prestado'] ? '<span class="badge bg-danger">Prestado</span>' : '<span class="badge bg-success">Disponible</span>';
            $rows .= "<tr><td>{$botones}</td><td>{$l['titulo']}</td><td>{$l['autor']}</td><td>{$l['genero']}</td><td>{$estado}</td></tr>";
        }

        return "
            <table class=\"table\">
                <thead><tr><th>#</th><th>Título</th><th>Autor</th><th>Género</th><th>Estado</th></tr></thead>
                <tbody>{$rows}</tbody>
            </table>
            <a onclick=\"fetchJSON('/?seccion=biblioteca&oper=alta&modo=ajax');return false\" data-bs-toggle=\"modal\" data-bs-target=\"#ventanaModal\" class=\"btn btn-primary\"><i class=\"bi bi-plus-circle\"></i> Nuevo Libro</a>";
    }

    static function alta()
    {
        $mensaje = ''; $boton = BOTON_ENVIAR_LIBRO; $disabled = '';
        if(Campo::val('paso')) {
            $l = new Libro();
            $l->insertar([
                'titulo' => Campo::val('titulo'), 'autor' => Campo::val('autor'), 
                'isbn' => Campo::val('isbn'), 'genero' => Campo::val('genero'),
                'anio_publicacion' => Campo::val('anio_publicacion'), 'editorial' => Campo::val('editorial'),
                'paginas' => Campo::val('paginas'), 'prestado' => Campo::val('prestado'),
                'ubicacion' => Campo::val('ubicacion')
            ]);
            $mensaje = '<div class="alert alert-success">Libro guardado con éxito</div>';
            $boton = ''; $disabled = 'disabled';
        }
        return self::formulario($boton, $mensaje, $disabled);
    }

    static function modi()
    {
        $mensaje = ''; $boton = BOTON_ENVIAR_LIBRO; $disabled = '';
        $l = new Libro();
        if(!Campo::val('paso')) {
            Formulario::sincro_form_bbdd($l->recuperar(Campo::val('id')));
        } else {
            $l->actualizar([
                'titulo' => Campo::val('titulo'), 'autor' => Campo::val('autor'), 
                'isbn' => Campo::val('isbn'), 'genero' => Campo::val('genero'),
                'anio_publicacion' => Campo::val('anio_publicacion'), 'editorial' => Campo::val('editorial'),
                'paginas' => Campo::val('paginas'), 'prestado' => Campo::val('prestado'),
                'ubicacion' => Campo::val('ubicacion')
            ], Campo::val('id'));
            $mensaje = '<div class="alert alert-success">Libro actualizado</div>';
            $boton = ''; $disabled = 'disabled';
        }
        return self::formulario($boton, $mensaje, $disabled);
    }

    static function baja()
    {
        $l = new Libro();
        if(!Campo::val('paso')) {
            Formulario::sincro_form_bbdd($l->recuperar(Campo::val('id')));
            return self::formulario(BOTON_ENVIAR_LIBRO, '<div class="alert alert-warning">¿Estás seguro de eliminar este libro?</div>', 'disabled');
        } else {
            $l->actualizar(['fecha_baja' => date('Ymd')], Campo::val('id'));
            return '<div class="alert alert-danger">Libro eliminado</div>';
        }
    }

    static function cons()
    {
        $l = new Libro();
        Formulario::sincro_form_bbdd($l->recuperar(Campo::val('id')));
        return self::formulario('', '', 'disabled');
    }
}
