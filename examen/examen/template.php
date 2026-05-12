<?php

    class Template
    {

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
                $contenido = preg_replace('/{{\s*'. preg_quote($key,'/') .'\s*}}/', htmlspecialchars($value),$contenido );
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
               ,'horario'  => Idioma::lit('horario')
               ,'biblioteca'  => Idioma::lit('biblioteca')
               ,'profesor' =>Idioma::lit('profesor')
            ]);

        }


        static function footer(){
            
            $template = new Template();

            return $template->render('footer');

        }


        static function seccion($seccion)
        {
            switch($seccion)
            {
                case 'usuarios':
                    $contenido = UsuarioController::pintar();
                break;

                case 'calendario':
                    $contenido = CalendarioController::pintar();
                break;

                case 'profesor':
                    $contenido = ProfesorController::pintar();
                break;

                default:
                    $contenido = PortadaController::pintar();
                break;
            }

            return $contenido;


        }

        static function navegacion($total_registros, $pagina, $seccion)
        {
            $pagina_siguiente = ($total_registros == LISTADO_TOTAL_POR_PAGINA)?  "<li class=\"page-item\"><a class=\"page-link\" href=\"/$seccion/{$pagina}\">Siguiente</a></li>" : '';
            $pagina_anterior  = ($pagina != 1)? "<li class=\"page-item\"><a class=\"page-link\" href=\"/$seccion/". ($pagina-2) ."\">Anterior</a></li>" : '';

            return "
                <nav>
                    <ul class=\"pagination\">
                        {$pagina_anterior}
                        {$pagina_siguiente}
                    </ul>
                </nav>
            ";



        }
    



    static function checkbox($id, $valor_actual = 0, $nombre_campo = 'toggle_prestado', $textos = ['No', 'Sí'])
    {
        $checked = ($valor_actual == 1);
        
        $checkbox_id = $nombre_campo . '_' . $id;
        $texto_estado = $checked ? $textos[1] : $textos[0];
        
        return "
        <form method=\"post\" class=\"d-inline\">
            <input type=\"hidden\" name=\"{$nombre_campo}\" value=\"{$id}\">
            <div class=\"form-check form-switch\">
                <input class=\"form-check-input\" type=\"checkbox\" 
                    id=\"{$checkbox_id}\" 
                    onchange=\"this.form.submit()\" 
                    " . ($checked ? 'checked' : '') . ">
                <label class=\"form-check-label\" for=\"{$checkbox_id}\">
                    {$texto_estado}
                </label>
            </div>
        </form>";


        //    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_prestado'])) {
        //$id = (int)$_POST['toggle_prestado'];
        //if ($id > 0) {
        //    $libro = new Libro();
        //    $registro = $libro->recuperar($id);
        //    if ($registro) {
        //        $nuevoEstado = $registro['prestado'] ? 0 : 1;
        //        $libro->actualizar([
        //            'prestado' => $nuevoEstado,
        //            'usuario_modi' => $_SESSION['usuario'] ?? 'admin'
        //        ], $id);
        //        
        //        header('Location: /biblioteca/');
        //        exit;
        //    }
        //}
        //}


    }

    static function filtro($seccion, $campos = [])
    {
        // $campos puede ser de dos tipos:
        // 1. Texto: 'titulo' => 'Buscar por título...'
        // 2. Select: 'prestado' => ['opciones' => ['todos' => 'Todos', '1' => 'Prestado', '0' => 'Disponible']]
        
        $html_campos = '';
        
        foreach ($campos as $nombre => $config) {

            if (is_string($config)) {
                $placeholder = $config;
                $valor = '';
                if (isset($_GET['filtro_' . $nombre])) {
                    $valor = htmlspecialchars($_GET['filtro_' . $nombre]);
                }
                
                $html_campos .= '
                <div class="col-md-6 mb-2">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" 
                            name="filtro_' . $nombre . '" 
                            class="form-control" 
                            placeholder="' . $placeholder . '" 
                            value="' . $valor . '">
                    </div>
                </div>';
            }

            elseif (is_array($config) && isset($config['opciones'])) {
                $valor_actual = '';
                if (isset($_GET['filtro_' . $nombre])) {
                    $valor_actual = $_GET['filtro_' . $nombre];
                }
                
                $opciones_html = '';
                foreach ($config['opciones'] as $valor_opcion => $texto_opcion) {
                    $selected = ($valor_actual == $valor_opcion) ? 'selected' : '';
                    $opciones_html .= '<option value="' . htmlspecialchars($valor_opcion) . '" ' . $selected . '>' . htmlspecialchars($texto_opcion) . '</option>';
                }
                
                $html_campos .= '
                <div class="col-md-6 mb-2">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-filter"></i>
                        </span>
                        <select name="filtro_' . $nombre . '" class="form-select">
                            ' . $opciones_html . '
                        </select>
                    </div>
                </div>';
            }
        }
        

        $hay_filtros = false;
        foreach ($campos as $nombre => $config) {
            if (isset($_GET['filtro_' . $nombre]) && $_GET['filtro_' . $nombre] != '') {
                $hay_filtros = true;
                break;
            }
        }
        
        return '
        <div class="card mb-3">
            <div class="card-header bg-light">
                <h5 class="mb-0">
                    <i class="fas fa-filter me-2"></i>
                    Filtros de búsqueda
                </h5>
            </div>
            <div class="card-body">
                <form method="get" class="row">
                    <input type="hidden" name="seccion" value="' . $seccion . '">
                    
                    ' . $html_campos . '
                    
                    <div class="col-12 mt-2">
                        <button type="submit" class="btn btn-primary btn-sm me-2">
                            <i class="fas fa-search me-1"></i>
                            Aplicar filtros
                        </button>
                        
                        ' . ($hay_filtros ? '
                        <a href="/' . $seccion . '/" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-times me-1"></i>
                            Limpiar filtros
                        </a>' : '') . '
                    </div>
                </form>
            </div>
        </div>';
    }

}