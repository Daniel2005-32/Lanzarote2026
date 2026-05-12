<?php
// includes/paginas/biblioteca.controller.php



// Definir botón de enviar
if (Campo::val('modo') == 'ajax')
    define('BOTON_ENVIAR_BIBLIOTECA', "<button onclick=\"fetchJSON('/biblioteca/".Campo::val('oper')."/". Campo::val('id') ."?modo=ajax','formulario');return false\" class=\"btn btn-primary\">". Idioma::lit('enviar'.Campo::val('oper'))."</button>");
else
    define('BOTON_ENVIAR_BIBLIOTECA', "<button type=\"submit\" class=\"btn btn-primary\">". Idioma::lit('enviar'.Campo::val('oper'))."</button>");

class BibliotecaController
{
    static $paso, $oper, $id, $titulo, $autor, $isbn, $genero, $anio_publicacion, $editorial, $paginas, $disponible, $ubicacion;
    
    static function pintar()
    {
        // Inicializar campos del formulario
        self::inicializacion_campos();
        
        // Determinar qué operación realizar
        switch(Campo::val('oper'))
        {
            case 'cons':
                $contenido = self::cons();
                break;
            case 'modi':
                $contenido = self::modi();
                break;
            case 'baja':
                $contenido = self::baja();
                break;
            case 'alta':
                $contenido = self::alta();
                break;
            case 'buscar':
                $contenido = self::buscar();
                break;
            default:
                $contenido = self::listado();
                break;
        }
        
        // Cabecera solo si no es AJAX
        if (Campo::val('modo') != 'ajax')
        {
            $h1cabecera = "<h1>". Idioma::lit('titulo'.Campo::val('oper'))." ". Idioma::lit(Campo::val('seccion')) ."</h1>";
        } else {
            $h1cabecera = "";
        }
        
        return "
        <div class=\"container contenido\">
            <section class=\"page-section biblioteca\" id=\"biblioteca\">
                {$h1cabecera}
                {$contenido}
            </section>
        </div>";
    }
    
    static function inicializacion_campos()
    {
        // Crear objetos para cada campo del formulario
        self::$paso              = new Hidden(['nombre' => 'paso']);
        self::$oper              = new Hidden(['nombre' => 'oper']);
        self::$id                = new Hidden(['nombre' => 'id']);
        self::$titulo            = new Text(['nombre' => 'titulo']);
        self::$autor             = new Text(['nombre' => 'autor']);
        self::$isbn              = new Text(['nombre' => 'isbn']);
        self::$genero            = new Text(['nombre' => 'genero']);
        self::$anio_publicacion  = new Text(['nombre' => 'anio_publicacion']);
        self::$editorial         = new Text(['nombre' => 'editorial']);
        self::$paginas           = new Text(['nombre' => 'paginas']);
        self::$ubicacion         = new Text(['nombre' => 'ubicacion']);
        self::$disponible        = new Hidden(['nombre' => 'disponible']);
        
        // Cargar los elementos en el formulario
        Formulario::cargar_elemento(self::$paso);
        Formulario::cargar_elemento(self::$oper);
        Formulario::cargar_elemento(self::$id);
        Formulario::cargar_elemento(self::$titulo);
        Formulario::cargar_elemento(self::$autor);
        Formulario::cargar_elemento(self::$isbn);
        Formulario::cargar_elemento(self::$genero);
        Formulario::cargar_elemento(self::$anio_publicacion);
        Formulario::cargar_elemento(self::$editorial);
        Formulario::cargar_elemento(self::$paginas);
        Formulario::cargar_elemento(self::$ubicacion);
        Formulario::cargar_elemento(self::$disponible);
    }
    
    static function formulario($boton_enviar='', $errores=[], $mensaje_exito='', $disabled='')
    {
        Formulario::disabled($disabled);
        Campo::val('paso', '1');
        
        // Configurar propiedades visibles de los campos
        self::$titulo->obligatorio = true;
        self::$titulo->etiqueta = 'Título *';
        self::$titulo->placeholder = 'Introduce el título del libro';
        
        self::$autor->obligatorio = true;
        self::$autor->etiqueta = 'Autor *';
        self::$autor->placeholder = 'Nombre del autor';
        
        self::$isbn->etiqueta = 'ISBN';
        self::$isbn->placeholder = 'Código ISBN (13 dígitos)';
        
        self::$genero->etiqueta = 'Género';
        self::$genero->placeholder = 'Novela, Ciencia Ficción, etc.';
        
        self::$anio_publicacion->etiqueta = 'Año de publicación';
        self::$anio_publicacion->placeholder = 'Ej: 2023';
        
        self::$editorial->etiqueta = 'Editorial';
        self::$editorial->placeholder = 'Nombre de la editorial';
        
        self::$paginas->etiqueta = 'Número de páginas';
        self::$paginas->placeholder = 'Ej: 350';
        
        self::$ubicacion->etiqueta = 'Ubicación en biblioteca';
        self::$ubicacion->placeholder = 'Ej: EST-001, BAL-205';
        
        // Establecer valores por defecto para campos vacíos
        if (empty(self::$titulo->valor)) self::$titulo->valor = '';
        if (empty(self::$autor->valor)) self::$autor->valor = '';
        if (empty(self::$isbn->valor)) self::$isbn->valor = '';
        if (empty(self::$genero->valor)) self::$genero->valor = '';
        if (empty(self::$anio_publicacion->valor)) self::$anio_publicacion->valor = '';
        if (empty(self::$editorial->valor)) self::$editorial->valor = '';
        if (empty(self::$paginas->valor)) self::$paginas->valor = '';
        if (empty(self::$ubicacion->valor)) self::$ubicacion->valor = '';
        
        return Formulario::pintar('/biblioteca/', $boton_enviar, $mensaje_exito);
    }
    
    static function sincro_form_bbdd($registro)
    {
        Formulario::sincro_form_bbdd($registro);
    }
    
    static function cons()
    {
        $biblioteca = new Biblioteca();
        $registro = $biblioteca->recuperar(Campo::val('id'));
        
        self::sincro_form_bbdd($registro);
        
        return self::formulario('', [], '', " disabled=\"disabled\" ");
    }
    
    static function baja()
    {
        $boton_enviar = BOTON_ENVIAR_BIBLIOTECA;
        $mensaje_exito = '';
        $disabled = " disabled=\"disabled\" ";
        
        if(!Campo::val('paso'))
        {
            $biblioteca = new Biblioteca();
            $registro = $biblioteca->recuperar(Campo::val('id'));
            self::sincro_form_bbdd($registro);
        }
        else
        {
            $biblioteca = new Biblioteca();
            $biblioteca->eliminar(Campo::val('id'));
            
            $mensaje_exito = '<p class="centrado alert alert-success">' . Idioma::lit('operacion_exito') . '</p>';
            $boton_enviar = '';
        }
        
        return self::formulario($boton_enviar, [], $mensaje_exito, $disabled);
    }
    
    static function modi()
    {
        $boton_enviar = BOTON_ENVIAR_BIBLIOTECA;
        $mensaje_exito = '';
        $disabled = '';
        
        if(!Campo::val('paso'))
        {
            $biblioteca = new Biblioteca();
            $registro = $biblioteca->recuperar(Campo::val('id'));
            self::sincro_form_bbdd($registro);
        }
        else
        {
            $numero_errores = Formulario::validacion();
            
            if(!$numero_errores)
            {
                $biblioteca = new Biblioteca();
                $datos_actualizar = [
                    'titulo'           => Campo::val('titulo'),
                    'autor'            => Campo::val('autor'),
                    'isbn'             => Campo::val('isbn'),
                    'genero'           => Campo::val('genero'),
                    'anio_publicacion' => Campo::val('anio_publicacion'),
                    'editorial'        => Campo::val('editorial'),
                    'paginas'          => Campo::val('paginas'),
                    'ubicacion'        => Campo::val('ubicacion')
                ];
                
                $biblioteca->actualizar($datos_actualizar, Campo::val('id'));
                
                $mensaje_exito = '<p class="centrado alert alert-success">' . Idioma::lit('operacion_exito') . '</p>';
                $disabled = " disabled=\"disabled\" ";
                $boton_enviar = '';
            }
        }
        
        return self::formulario($boton_enviar, [], $mensaje_exito, $disabled);
    }
    
    static function alta()
    {
        $boton_enviar = BOTON_ENVIAR_BIBLIOTECA;
        $mensaje_exito = '';
        $errores = [];
        $disabled = '';
        
        // Si se envió el formulario
        if(Campo::val('paso') == '1')
        {
            // Validar campos individualmente
            $titulo = trim(Campo::val('titulo'));
            $autor = trim(Campo::val('autor'));
            $isbn = trim(Campo::val('isbn'));
            $genero = trim(Campo::val('genero'));
            $anio = trim(Campo::val('anio_publicacion'));
            $editorial = trim(Campo::val('editorial'));
            $paginas = trim(Campo::val('paginas'));
            $ubicacion = trim(Campo::val('ubicacion'));
            
            // Validaciones
            if(empty($titulo)) {
                $errores['titulo'] = 'El título es obligatorio';
            }
            
            if(empty($autor)) {
                $errores['autor'] = 'El autor es obligatorio';
            }
            
            if(!empty($anio) && !is_numeric($anio)) {
                $errores['anio_publicacion'] = 'El año debe ser un número';
            }
            
            if(!empty($paginas) && !is_numeric($paginas)) {
                $errores['paginas'] = 'Las páginas deben ser un número';
            }
            
            // Si no hay errores, insertar
            if(empty($errores))
            {
                $biblioteca = new Biblioteca();
                
                $nuevo_libro = [
                    'titulo'           => $titulo,
                    'autor'            => $autor,
                    'isbn'             => $isbn,
                    'genero'           => $genero,
                    'anio_publicacion' => $anio,
                    'editorial'        => $editorial,
                    'paginas'          => $paginas,
                    'disponible'       => '1',
                    'ubicacion'        => $ubicacion
                ];
                
                // Intentar insertar
                try {
                    $resultado = $biblioteca->insertar($nuevo_libro);
                    
                    if($resultado) {
                        $mensaje_exito = '<div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle me-2"></i>Libro añadido correctamente
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>';
                        $disabled = " disabled=\"disabled\" ";
                        $boton_enviar = '';
                        
                        // También podemos mostrar un mensaje con los datos insertados
                        $mensaje_exito .= '<div class="alert alert-info mt-3">
                            <h6>Resumen del libro añadido:</h6>
                            <ul class="mb-0">
                                <li><strong>Título:</strong> ' . htmlspecialchars($titulo) . '</li>
                                <li><strong>Autor:</strong> ' . htmlspecialchars($autor) . '</li>
                                <li><strong>Género:</strong> ' . htmlspecialchars($genero) . '</li>
                                <li><strong>ISBN:</strong> ' . htmlspecialchars($isbn) . '</li>
                            </ul>
                        </div>';
                        
                        // Limpiar campos
                        $_POST = []; // Limpiar POST
                    } else {
                        $mensaje_exito = '<div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle me-2"></i>Error al guardar el libro. Inténtalo de nuevo.
                        </div>';
                    }
                } catch (Exception $e) {
                    $mensaje_exito = '<div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle me-2"></i>Error: ' . htmlspecialchars($e->getMessage()) . '
                    </div>';
                }
            }
        }
        
        return self::formulario($boton_enviar, $errores, $mensaje_exito, $disabled);
    }
    
    static function buscar()
    {
        $busqueda = Campo::val('busqueda');
        $biblioteca = new Biblioteca();
        
        // Obtener todos los libros si no hay búsqueda específica
        if (empty($busqueda)) {
            // Obtener todos los libros paginados
            $libros = $biblioteca->get_rows([
                'limit'  => 50, // Límite para mostrar en búsqueda
                'order'  => 'titulo ASC'
            ]);
            $mensaje_resultados = '<h5 class="mt-4"><i class="bi bi-book"></i> Todos los libros disponibles</h5>';
        } else {
            // Buscar libros según el criterio
            $libros = $biblioteca->buscarLibros($busqueda);
            $mensaje_resultados = '<h5 class="mt-4"><i class="bi bi-search"></i> Resultados para: "' . htmlspecialchars($busqueda) . '"</h5>';
        }
        
        // Generar HTML de resultados
        $resultados_html = '';
        if (empty($libros)) {
            $resultados_html = '<div class="alert alert-info mt-4">No se encontraron resultados para: "' . htmlspecialchars($busqueda) . '"</div>';
        } else {
            $resultados_html = '<div class="mt-3">';
            $resultados_html .= $mensaje_resultados;
            $resultados_html .= '<p class="text-muted">Se encontraron ' . count($libros) . ' libro(s)</p>';
            $resultados_html .= self::generarTablaLibros($libros);
            $resultados_html .= '</div>';
        }
        
        return "
        <div class='row mb-4'>
            <div class='col-md-12'>
                <div class='card'>
                    <div class='card-header bg-primary text-white'>
                        <div class='d-flex justify-content-between align-items-center'>
                            <h4 class='mb-0'><i class='bi bi-search'></i> Buscar Libros</h4>
                            <span class='badge bg-light text-dark'>
                                <i class='bi bi-book'></i> Biblioteca
                            </span>
                        </div>
                    </div>
                    <div class='card-body'>
                        <!-- Formulario de búsqueda -->
                        <form method='GET' action='' class='mb-4'>
                            <input type='hidden' name='seccion' value='biblioteca'>
                            <input type='hidden' name='oper' value='buscar'>
                            
                            <div class='input-group input-group-lg'>
                                <span class='input-group-text bg-light'>
                                    <i class='bi bi-search text-primary'></i>
                                </span>
                                <input type='text' 
                                    name='busqueda' 
                                    class='form-control' 
                                    placeholder='Buscar por título, autor, ISBN o género...'
                                    value='" . htmlspecialchars($busqueda) . "'
                                    autofocus>
                                <button class='btn btn-primary' type='submit'>
                                    <i class='bi bi-search'></i> Buscar
                                </button>
                                <a href='/biblioteca/?oper=buscar' class='btn btn-outline-secondary'>
                                    <i class='bi bi-x-circle'></i> Limpiar
                                </a>
                            </div>
                            <div class='row mt-2'>
                                <div class='col-md-12'>
                                    <small class='form-text text-muted'>
                                        <i class='bi bi-info-circle'></i> Deja el campo vacío y presiona Buscar para ver todos los libros
                                    </small>
                                </div>
                            </div>
                        </form>
                        
                        <!-- Resultados -->
                        {$resultados_html}
                        
                        <!-- Botones de acción -->
                        <div class='mt-4 pt-3 border-top'>
                            <a href='/biblioteca/' class='btn btn-outline-primary'>
                                <i class='bi bi-list'></i> Ver listado paginado
                            </a>
                            <a onclick=\"fetchJSON('/biblioteca/alta?modo=ajax')\" 
                            data-bs-toggle='modal' 
                            data-bs-target='#ventanaModal' 
                            class='btn btn-success ms-2'>
                                <i class='bi bi-plus-circle'></i> Añadir nuevo libro
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>";
    }
    
    static function listado()
    {
        if(is_numeric(Campo::val('pagina')))
        {
            $pagina = Campo::val('pagina');
            $offset = LISTADO_TOTAL_POR_PAGINA * $pagina;
        }
        else{
            $offset = '0';
        }
        $pagina++;
        
        $biblioteca = new Biblioteca();
        
        // Obtener libros con paginación
        $datos_consulta = $biblioteca->get_rows([
            'limit'  => LISTADO_TOTAL_POR_PAGINA,
            'offset' => $offset,
            'order'  => 'titulo ASC'
        ]);
        
        echo "<!-- DEBUG: Total libros obtenidos: " . count($datos_consulta) . " -->";
        
        $listado_libros = '';
        $total_registros = 0;
        
        foreach($datos_consulta as $indice => $registro)
        {
            $disponible_badge = $registro['disponible'] 
                ? '<span class="badge bg-success"><i class="bi bi-check-circle"></i> Sí</span>'
                : '<span class="badge bg-warning"><i class="bi bi-clock-history"></i> No</span>';
            
            $botonera = "
                <a onclick=\"fetchJSON('/biblioteca/cons/{$registro['id']}?modo=ajax')\" data-bs-toggle=\"modal\" data-bs-target=\"#ventanaModal\" class=\"btn btn-secondary\"><i class=\"bi bi-search\"></i></a>
                <a onclick=\"fetchJSON('/biblioteca/modi/{$registro['id']}?modo=ajax')\" data-bs-toggle=\"modal\" data-bs-target=\"#ventanaModal\" class=\"btn btn-primary\"><i class=\"bi bi-pencil-square\"></i></a>
                <a onclick=\"fetchJSON('/biblioteca/baja/{$registro['id']}?modo=ajax')\" data-bs-toggle=\"modal\" data-bs-target=\"#ventanaModal\" class=\"btn btn-danger\"><i class=\"bi bi-trash\"></i></a>
            ";
            
            $listado_libros .= "
                <tr>
                    <th style=\"white-space:nowrap\" scope=\"row\">{$botonera}</th>
                    <td><strong>{$registro['titulo']}</strong></td>
                    <td>{$registro['autor']}</td>
                    <td>{$registro['genero']}</td>
                    <td>{$registro['anio_publicacion']}</td>
                    <td>{$disponible_badge}</td>
                    <td><code>{$registro['ubicacion']}</code></td>
                    <td><small class=\"text-muted\">{$registro['isbn']}</small></td>
                </tr>
            ";
            
            $total_registros++;
        }
        
        // Barra de navegación
        $barra_navegacion = Template::navegacion($total_registros, $pagina);
        
        return "
        <div class='row mb-4'>
            <div class='col-md-12'>
                <div class='card'>
                    <div class='card-header bg-primary text-white'>
                        <div class='d-flex justify-content-between align-items-center'>
                            <h4 class='mb-0'><i class='bi bi-book'></i> Biblioteca</h4>
                            <div>
                                <span class='badge bg-light text-dark'>
                                    <i class='bi bi-book'></i> " . $total_registros . " libros
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class='card-body'>
                        <div class='row mb-4'>
                            <div class='col-md-12'>
                                <div class='btn-group' role='group'>
                                    <a href='/biblioteca/' class='btn btn-outline-primary'>
                                        <i class='bi bi-list'></i> Todos
                                    </a>
                                    <a href='/biblioteca/?oper=buscar' class='btn btn-info'>
                                        <i class='bi bi-search'></i> Buscar
                                    </a>
                                </div>
                                
                                <a onclick=\"fetchJSON('/biblioteca/alta?modo=ajax')\" 
                                   data-bs-toggle='modal' 
                                   data-bs-target='#ventanaModal' 
                                   class='btn btn-success float-end'>
                                    <i class='bi bi-plus-circle'></i> Añadir Libro
                                </a>
                            </div>
                        </div>
                        
                        <div class='table-responsive'>
                            <table class='table table-hover'>
                                <thead class='table-dark'>
                                    <tr>
                                        <th scope='col'>Acciones</th>
                                        <th scope='col'>Título</th>
                                        <th scope='col'>Autor</th>
                                        <th scope='col'>Género</th>
                                        <th scope='col'>Año</th>
                                        <th scope='col'>Disponible</th>
                                        <th scope='col'>Ubicación</th>
                                        <th scope='col'>ISBN</th>
                                    </tr>
                                </thead>
                                <tbody>
                                {$listado_libros}
                                </tbody>
                            </table>
                        </div>
                        
                        {$barra_navegacion}
                        
                        <a onclick=\"fetchJSON('/biblioteca/alta?modo=ajax')\" 
                           data-bs-toggle='modal' 
                           data-bs-target='#ventanaModal' 
                           class='btn btn-primary'>
                            <i class='bi bi-file-earmark-plus'></i> Añadir libro
                        </a>
                    </div>
                </div>
            </div>
        </div>";
    }
    
    static function generarTablaLibros($libros)
    {
        if (empty($libros)) {
            return '<div class="alert alert-info text-center">No hay libros en la biblioteca</div>';
        }
        
        $html = '<table class="table table-hover table-striped">';
        $html .= '<thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Autor</th>
                        <th>Género</th>
                        <th>Año</th>
                        <th>Disponible</th>
                        <th>Ubicación</th>
                        <th>Acciones</th>
                    </tr>
                  </thead>
                  <tbody>';
        
        foreach ($libros as $libro) {
            $disponible_badge = $libro['disponible'] 
                ? '<span class="badge bg-success"><i class="bi bi-check-circle"></i> Sí</span>'
                : '<span class="badge bg-warning"><i class="bi bi-clock-history"></i> No</span>';
            
            $botonera = "
                <div class='btn-group btn-group-sm' role='group'>
                    <a onclick=\"fetchJSON('/biblioteca/cons/{$libro['id']}?modo=ajax')\" 
                       data-bs-toggle='modal' 
                       data-bs-target='#ventanaModal' 
                       class='btn btn-info' 
                       title='Ver detalles'>
                        <i class='bi bi-eye'></i>
                    </a>
                    <a onclick=\"fetchJSON('/biblioteca/modi/{$libro['id']}?modo=ajax')\" 
                       data-bs-toggle='modal' 
                       data-bs-target='#ventanaModal' 
                       class='btn btn-primary' 
                       title='Editar'>
                        <i class='bi bi-pencil'></i>
                    </a>
                    <a onclick=\"fetchJSON('/biblioteca/baja/{$libro['id']}?modo=ajax')\" 
                       data-bs-toggle='modal' 
                       data-bs-target='#ventanaModal' 
                       class='btn btn-danger' 
                       title='Eliminar'>
                        <i class='bi bi-trash'></i>
                    </a>
                </div>
            ";
            
            $html .= "
                <tr>
                    <td><strong>#{$libro['id']}</strong></td>
                    <td>
                        <strong>{$libro['titulo']}</strong><br>
                        <small class='text-muted'>ISBN: {$libro['isbn']}</small>
                    </td>
                    <td>{$libro['autor']}</td>
                    <td><span class='badge bg-secondary'>{$libro['genero']}</span></td>
                    <td>{$libro['anio_publicacion']}</td>
                    <td>{$disponible_badge}</td>
                    <td><code>{$libro['ubicacion']}</code></td>
                    <td>{$botonera}</td>
                </tr>
            ";
        }
        
        $html .= '</tbody></table>';
        return $html;
    }
}
?>