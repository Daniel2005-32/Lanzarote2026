<?php
ob_start() ;
define('LISTADO_TOTAL_POR_PAGINA',10);

define('EREG_VALIDACION_EMAIL', '/^[A-z0-9\\._-]+@[A-z0-9][A-z0-9-]*(\\.[A-z0-9_-]+)*\\.([A-z]{2,6})$/');

// Detectar la URL base automáticamente (compatible con subcarpetas y dominios raíz)
if (isset($_SERVER['DOCUMENT_ROOT']) && !empty($_SERVER['DOCUMENT_ROOT'])) {
    $doc_root = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);
    $proj_root = str_replace('\\', '/', dirname(__DIR__));
    
    $base_url = str_replace($doc_root, '', $proj_root);
    $base_url = '/' . ltrim($base_url, '/');
    define('BASE_URL', rtrim($base_url, '/') . '/');
} else {
    // Fallback para CLI o si DOCUMENT_ROOT no está disponible
    define('BASE_URL', '/lanzarote.lan/'); 
}

//Devuelve fechas en formato dd/mm/yyyy
function fmto_fecha($aaaammdd,$separador = '/')
{

    $aaaammdd = str_replace('-','',$aaaammdd);

    $anho = substr($aaaammdd,0,4);
    $mes  = substr($aaaammdd,4,2);
    $dia  = substr($aaaammdd,6,2);

    return "{$dia}{$separador}{$mes}{$separador}{$anho}";
}



spl_autoload_register(function ($class) {

    switch($class)
    {
        case 'Query':
            require_once "includes/bbdd/query.php";
        break;
        case 'BBDD':
            require_once "includes/bbdd/bbdd.php";
        break;
        case 'Template':
            require_once "includes/template.php";
        break;
        case 'Idioma':
            require_once "includes/idioma.php";
        break;
        case 'PortadaController':
            require_once "includes/paginas/portada.controller.php";
        break;
        case 'UsuarioController':
            require_once "includes/paginas/usuario.controller.php";
        break;
        case 'CalendarioController':
            require_once "includes/paginas/calendario.controller.php";
        break;
        case 'HorarioController':
            require_once "includes/paginas/horario.controller.php";
        break;
        case 'PruebaController':
            require_once 'includes/paginas/prueba.controller.php';
        break;
        case 'EjemploController':
            require_once 'includes/paginas/ejemplo.controller.php';
        break;
        case 'Campo':
            require_once "includes/campo.php";
        break;
        case 'Elemento':
            require_once "includes/elementos/elemento.php";
        break;
        case 'Text':
            require_once "includes/elementos/text.php";
        break;
        case 'Password':
            require_once "includes/elementos/password.php";
        break;
        case 'Hidden':
            require_once "includes/elementos/hidden.php";
        break;
        case 'IEmail':
            require_once "includes/elementos/iemail.php";
        break;
        case 'Select':
            require_once "includes/elementos/select.php";
        break;
        case 'Number':
            require_once 'includes/elementos/number.php';
        break;
        case 'Radio':
            require_once 'includes/elementos/radio.php';
        break;
        case 'Checkbox':
            require_once "includes/elementos/checkbox.php";
        break;
        case 'Formulario':
            require_once "includes/formulario.php";
        break;
        case 'Base':
            require_once "includes/modelos/base.php";
        break;
        case 'Usuario':
            require_once "includes/modelos/usuario.php";
        break;
        case 'Horario':
            require_once "includes/modelos/horario.php";
        break;
        case 'Curso':
            require_once "includes/modelos/curso.php";
        break;
        case 'Persona':
            require_once "includes/modelos/persona.php";
        case 'Prueba':
            require_once 'includes/modelos/prueba.php';
        break;
        case 'Ejemplo':
            require_once 'includes/modelos/ejemplo.php';
        break;

    }
});