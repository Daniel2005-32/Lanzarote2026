<?php

class Template
{
    public $templateDir;
    
    public function __construct($templateDir='tpl')
    {
        $this->templateDir = rtrim($templateDir,'/');
    }

    public function render($file,$vars = [])
    {
        $path = "{$this->templateDir}/{$file}.tpl";

        if (!file_exists($path))
            throw new Exception("La plantilla {$file} no existe en {$this->templateDir}");

        $contenido = file_get_contents($path);

        foreach($vars as $key => $value)
        {
            $contenido = preg_replace('/{{\s*'. preg_quote($key,'/') .'\s*}}/', htmlspecialchars($value), $contenido);
        }

        return $contenido;
    }

    static function header($titulo,$descripcion='',$author='1DAW')
    {
        $template = new Template();

        return $template->render('header',[
            'titulo'      => $titulo
           ,'description' => $descripcion
           ,'author'      => $author
        ]);
    }

    static function nav()
    {
        $template = new Template();

        return $template->render('navegacion',[
            'portfolio' => Idioma::lit('portfolio')
           ,'acercade'  => Idioma::lit('acercade')
           ,'contacto'  => Idioma::lit('contacto')
           ,'usuarios'  => Idioma::lit('usuarios')
           ,'horario'   => Idioma::lit('horario')
           ,'biblioteca'=> Idioma::lit('biblioteca')
           ,'profesores'=> Idioma::lit('profesores')
        ]);
    }

    static function footer(){
        $template = new Template();
        return $template->render('footer');
    }

    static function seccion($seccion)
    {
        // Determinar título dinámico
        $titulo_dinamico = self::obtenerTituloDinamico($seccion);
        
        // Actualizar título de página via JavaScript
        $js_titulo = self::actualizarTituloPagina($titulo_dinamico);

        switch($seccion)
        {   

            case 'profesores':
                if (!class_exists('ProfesoresController')){
                    require_once "includes/paginas/biblioteca.controller.php";
                }
                $contenido = ProfesoresController::pintar();
                break;

            case 'biblioteca':
                // Verificar que el controlador existe antes de llamarlo
                if (!class_exists('BibliotecaController')) {
                    require_once "includes/paginas/biblioteca.controller.php";
                }
                $contenido = BibliotecaController::pintar();
                break;

            case 'horario':
                // Verificar que el controlador existe antes de llamarlo
                if (!class_exists('HorarioController')) {
                    require_once "includes/paginas/horario.controller.php";
                }
                $contenido = HorarioController::pintar();
                break;

            case 'usuarios':
                // Verificar que el controlador existe antes de llamarlo
                if (!class_exists('UsuarioController')) {
                    require_once "includes/paginas/usuario.controller.php";
                }
                $contenido = UsuarioController::pintar();
                break;

            default:
                // Verificar que el controlador existe antes de llamarlo
                if (!class_exists('PortadaController')) {
                    require_once "includes/paginas/portada.controller.php";
                }
                $contenido = PortadaController::pintar();
                break;
        }

        return $js_titulo . $contenido;
    }

    static function obtenerTituloDinamico($seccion)
    {
        switch($seccion) {
            case 'biblioteca':
                $oper = Campo::val('oper');
                switch($oper) {
                    case 'cons':
                        return "Consultar Libro";
                    case 'modi':
                        return "Modificar Libro";
                    case 'baja':
                        return "Eliminar Libro";
                    case 'alta':
                        return "Añadir Libro";
                    case 'buscar':
                        return "Buscar Libros";
                    default:
                        return "Gestión de Biblioteca";
                }
                
            case 'horario':
                // Verificar si hay curso_id en la URL
                $curso_id = isset($_GET['curso_id']) ? $_GET['curso_id'] : null;
                
                if ($curso_id) {
                    // Intentar obtener nombre del curso desde BD
                    try {
                        $sql = "SELECT CONCAT(nombre_grado, ' ', curso_numero, letra) as nombre_curso 
                                FROM cursos WHERE id = '{$curso_id}'";
                        $query = new Query($sql);
                        $curso = $query->recuperar();
                        
                        if ($curso && !empty($curso['nombre_curso'])) {
                            return "Horarios de " . $curso['nombre_curso'];
                        }
                    } catch (Exception $e) {
                        // Si falla, usar título por defecto
                    }
                }
                return "Horarios del Curso";
                
            case 'usuarios':
                $oper = Campo::val('oper');
                switch($oper) {
                    case 'cons':
                        return "Consultar Usuario";
                    case 'modi':
                        return "Modificar Usuario";
                    case 'baja':
                        return "Eliminar Usuario";
                    case 'alta':
                        return "Añadir Usuario";
                    default:
                        return "Gestión de Usuarios";
                }
                
            case 'portada':
            default:
                return "Inicio";
        }
    }

    static function actualizarTituloPagina($titulo)
    {
        // JavaScript para actualizar título y meta tags
        return "
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Actualizar título de la página
                document.title = '{$titulo} - Centro Educativo';
                
                // Actualizar meta description si existe
                var metaDesc = document.querySelector('meta[name=\"description\"]');
                if (metaDesc) {
                    metaDesc.setAttribute('content', '{$titulo} - Centro Educativo');
                }
                
                // Actualizar Open Graph tags para redes sociales
                var ogTitle = document.querySelector('meta[property=\"og:title\"]');
                if (ogTitle) {
                    ogTitle.setAttribute('content', '{$titulo}');
                }
                
                // También puedes actualizar el H1 principal si quieres
                setTimeout(function() {
                    var h1Principal = document.querySelector('h1.card-title, h1.display-6');
                    if (h1Principal && h1Principal.textContent.includes('Grupo:')) {
                        // Opcional: Actualizar el H1 con el mismo título
                        // h1Principal.textContent = '{$titulo}';
                    }
                }, 100);
            });
        </script>";
    }

    static function navegacion($total_registros, $pagina)
    {
        // $pagina ya viene incrementada desde el controlador (ej: si es página 0, viene como 1)
        $pagina_actual = $pagina - 1;
        
        // Botón ANTERIOR - si no es la primera página
        $anterior = '';
        if ($pagina_actual > 0) {
            $url_anterior = $pagina_actual - 1;
            $anterior = '<li class="page-item">
                <a class="page-link" href="/?seccion=' . Campo::val('seccion') . '&pagina=' . $url_anterior . '">
                    ← Anterior
                </a>
            </li>';
        }
        
        // Botón SIGUIENTE - si hay más registros que caben en una página
        $siguiente = '';
        if ($total_registros == LISTADO_TOTAL_POR_PAGINA) {
            $url_siguiente = $pagina_actual + 1;
            $siguiente = '<li class="page-item">
                <a class="page-link" href="/?seccion=' . Campo::val('seccion') . '&pagina=' . $url_siguiente . '">
                    Siguiente →
                </a>
            </li>';
        }
        
        // Solo mostrar si hay algo que mostrar
        if ($anterior == '' && $siguiente == '') {
            return '';
        }
        
        return '
        <nav>
            <ul class="pagination">
                ' . $anterior . '
                ' . $siguiente . '
            </ul>
        </nav>';
    }
    
}