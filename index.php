<?php

    require "includes/general.php";

    $seccion = Campo::val('seccion') ?? '';
    $modo = Campo::val('modo') ?? '';
    $oper = Campo::val('oper') ?? '';

    if ($modo == 'ajax')
    {
        error_reporting(0);
        ini_set('display_errors', 0);
        ob_clean();
        header('Content-Type: application/json');

        $salida = [];
 
        $salida['titulo'] = Idioma::lit('titulo'.$oper)." ". Idioma::lit($seccion);
        $salida['contenido'] = Template::seccion($seccion);

        // Fix paths and links in AJAX content
        $salida['contenido'] = str_replace(
            ['href="/', 'src="/', "fetchJSON('/", 'action="/'], 
            ['href="' . BASE_URL, 'src="' . BASE_URL, "fetchJSON('" . BASE_URL, 'action="' . BASE_URL], 
            $salida['contenido']
        );

        echo json_encode($salida);
        exit;
    }
    else
    {
        $titulo_lit = $seccion ? 'title_'.$seccion : 'hola';
        
        $html = Template::header(Idioma::lit($titulo_lit));
        $html .= Template::nav();
        $html .= Template::seccion($seccion);
        $html .= Template::footer();

        // Fix all internal paths and links globally
        echo str_replace(
            ['href="/', 'src="/', "fetchJSON('/", 'action="/'], 
            ['href="' . BASE_URL, 'src="' . BASE_URL, "fetchJSON('" . BASE_URL, 'action="' . BASE_URL], 
            $html
        );
    }
    
?>
