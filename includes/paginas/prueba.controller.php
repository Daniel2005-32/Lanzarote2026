<?php

if (Campo::val('oper') == 'alta' && !defined('BOTON_ENVIAR'))
    define('BOTON_ENVIAR',"<button onclick=\"fetchJSON('/?seccion=prueba&oper=alta&modo=ajax','formulario');return false\" class=\"btn btn-primary\">". Idioma::lit('enviar'.Campo::val('oper'))."</button>");


if (Campo::val('modo') == 'ajax' && !defined('BOTON_ENVIAR'))
    define('BOTON_ENVIAR',"<button onclick=\"fetchJSON('/?seccion=prueba&oper=".Campo::val('oper')."&id=". Campo::val('id') ."&modo=ajax','formulario');return false\" class=\"btn btn-primary\">". Idioma::lit('enviar'.Campo::val('oper'))."</button>");
elseif(!defined('BOTON_ENVIAR'))
    define('BOTON_ENVIAR',"<button type=\"submit\" class=\"btn btn-primary\">". Idioma::lit('enviar'.Campo::val('oper'))."</button>");

class PruebaController
{

    static $nombre,$numero,$genero,$opcion,$activo,$oper,$id,$paso;


    static function pintar()
    {
        $contenido = '';




        self::inicializacion_campos();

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
            default:
                $contenido = self::listado();
                $volver = '';
            break;
        }

      

        $h1cabecera = '';
        if (Campo::val('modo') != 'ajax')
        {
            $h1cabecera = "<h1>". Idioma::lit('titulo'.Campo::val('oper'))." ". Idioma::lit(Campo::val('seccion')) ."</h1>";
        }

      
        return "
        <div class=\"container contenido\">
        <section class=\"page-section prueba\" id=\"formulario\">
            {$h1cabecera}
            {$contenido}
        </section>
        </div>
        
        ";


    }

    static function inicializacion_campos()
    {
        self::$paso      = new Hidden(['nombre' => 'paso']);
        self::$oper      = new Hidden(['nombre' => 'oper']);
        self::$id        = new Hidden(['nombre' => 'id']);
        self::$nombre    = new Text  (['nombre' => 'nombre']);
        self::$numero    = new Number(['nombre' => 'numero', 'type' => 'number']);
        self::$genero = new Select([
            'nombre' => 'genero',
            'placeholder' => false,
            'options' => [
                'basico' => Idioma::lit('basico'),
                'medio' => Idioma::lit('medio'),
                'avanzado' => Idioma::lit('avanzado'),
            ]
        ]);
        self::$opcion = new Radio([
            'nombre' => 'opcion',
            'options' => [
                'si' => 'Sí',
                'no' => 'No',
                'talvez' => 'Tal vez'
            ]
        ]);
        self::$activo   = new Checkbox(['nombre' => 'activo']);

        Formulario::cargar_elemento(self::$paso);
        Formulario::cargar_elemento(self::$oper);
        Formulario::cargar_elemento(self::$id);
        Formulario::cargar_elemento(self::$nombre);
        Formulario::cargar_elemento(self::$numero);
        Formulario::cargar_elemento(self::$genero);
        Formulario::cargar_elemento(self::$opcion);
        Formulario::cargar_elemento(self::$activo);


    }


    static function formulario($boton_enviar='',$errores=[],$mensaje_exito='',$disabled='')
    {
        Formulario::disabled($disabled);

        Campo::val('paso','1');

        
        return Formulario::pintar('/?seccion=prueba/', $boton_enviar, $mensaje_exito);



    }

    static function sincro_form_bbdd($registro)
    {
        Formulario::sincro_form_bbdd($registro);
    }


    static function cons()
    {
        $prueba = new Prueba();
        $registro = $prueba->recuperar(Campo::val('id'));

        self::sincro_form_bbdd($registro);

        return self::formulario('',[],''," disabled=\"disabled\" ");
    }

    static function baja()
    {
        $boton_enviar = BOTON_ENVIAR;
        $errores = [];
        $mensaje_exito='';
        $disabled =" disabled=\"disabled\" ";
        if(!Campo::val('paso'))
        {
            $prueba = new Prueba();
            $registro = $prueba->recuperar(Campo::val('id'));

            self::sincro_form_bbdd($registro);

        }
        else
        {

            $prueba = new Prueba();

            $datos_actualizar = [];
            $datos_actualizar['fecha_baja'] = date('Ymd');

            $prueba->actualizar($datos_actualizar,Campo::val('id'));

            $mensaje_exito = '<p class="centrado alert alert-success" >' . Idioma::lit('operacion_exito') .  '</p>';

            $boton_enviar = '';
        }

        return self::formulario($boton_enviar,$errores,$mensaje_exito,$disabled);
    }

    static function modi()
    {
        $boton_enviar = BOTON_ENVIAR;
        $errores = [];
        $mensaje_exito='';
        $disabled='';
        if(!Campo::val('paso'))
        {
            $prueba = new Prueba();
            $registro = $prueba->recuperar(Campo::val('id'));


            self::sincro_form_bbdd($registro);

        }
        else
        {

            $numero_errores = Formulario::validacion();

            if(!$numero_errores)
            {
                $prueba = new Prueba();

                $datos_actualizar = [];
                $datos_actualizar['nombre'] = Campo::val('nombre');
                $datos_actualizar['numero'] = Campo::val('numero');
                $datos_actualizar['genero'] = Campo::val('genero');
                $datos_actualizar['opcion'] = Campo::val('opcion');
                $datos_actualizar['activo'] = (Campo::val('activo') ? 1:0);

                $prueba->actualizar($datos_actualizar,Campo::val('id'));

                $mensaje_exito = '<p class="centrado alert alert-success" >' . Idioma::lit('operacion_exito') .  '</p>';

                $disabled =" disabled=\"disabled\" ";
                $boton_enviar = '';
            }


        }

        return self::formulario($boton_enviar,$errores,$mensaje_exito,$disabled);
    }

    static function alta()
    {

        /*
            ,nick          VARCHAR(255) NOT NULL
            ,nombre        VARCHAR(255)
            ,apellidos     VARCHAR(255)
            ,email         VARCHAR(255)
            ,password      VARCHAR(255)
        */
        $boton_enviar = BOTON_ENVIAR;
        $errores = [];
        $mensaje_exito='';
        $disabled='';
        if(Campo::val('paso'))
        {

            $numero_errores = Formulario::validacion();

            if(!$numero_errores)
            {
                $nuevo_prueba = [];
                $nuevo_prueba['nombre'] = Campo::val('nombre');
                $nuevo_prueba['numero'] = Campo::val('numero');
                $nuevo_prueba['genero'] = Campo::val('genero');
                $nuevo_prueba['opcion'] = Campo::val('opcion');
                $nuevo_prueba['activo'] = (Campo::val('activo') ? 1:0);

                $prueba = new Prueba();
                $prueba->insertar($nuevo_prueba);

              
                $mensaje_exito = '<p class="centrado alert alert-success" >' . Idioma::lit('operacion_exito') .  '</p>';

                $disabled =" disabled=\"disabled\" ";
                $boton_enviar = '';
            }


        }

        return self::formulario($boton_enviar,$errores,$mensaje_exito,$disabled);

    }


    static function listado()
    {
        if(is_numeric(Campo::val('pagina')))
        {
            $pagina = Campo::val('pagina');
            $offset = LISTADO_TOTAL_POR_PAGINA * $pagina;
        }
        else{
            $pagina = 0;
            $offset = '0';
        }
        $pagina++;

        $prueba = new Prueba();

        $datos_consulta = $prueba->get_rows([
             'wheremayor' => [
                'fecha_baja' => date('Ymd')
            ]
            ,'limit'  => LISTADO_TOTAL_POR_PAGINA
            ,'offset' => $offset
        ]);

        

        $listado_prueba= '';
        $total_registros = 0;
        foreach($datos_consulta as $indice => $registro)
        {

            $botonera = "
                <a onclick=\"fetchJSON('/?seccion=prueba&oper=cons&id={$registro['id']}&modo=ajax')\" data-bs-toggle=\"modal\" data-bs-target=\"#ventanaModal\" class=\"btn btn-secondary\"><i class=\"bi bi-search\"></i></a>
                <a onclick=\"fetchJSON('/?seccion=prueba&oper=modi&id={$registro['id']}&modo=ajax')\" data-bs-toggle=\"modal\" data-bs-target=\"#ventanaModal\" class=\"btn btn-primary\"><i class=\"bi bi-pencil-square\"></i></a>
                <a onclick=\"fetchJSON('/?seccion=prueba&oper=baja&id={$registro['id']}&modo=ajax')\" data-bs-toggle=\"modal\" data-bs-target=\"#ventanaModal\" class=\"btn btn-danger\"><i class=\"bi bi-trash\"></i></a>
            ";

            $listado_prueba .= "
                <tr>
                    <th style=\"white-space:nowrap\" scope=\"row\">{$botonera}</th>
                    <td>". ($registro['nombre'] ?? '') . "</td>
                    <td>". ($registro['numero'] ?? '') . "</td>
                    <td>". ($registro['genero'] ?? '') . "</td>
                    <td>". ($registro['opcion'] ?? '') . "</td>
                    <td>". (($registro['activo'] ?? 0) ? Idioma::lit('si') : Idioma::lit('no')) . "</td>
                    <td>". fmto_fecha($registro['fecha_alta']) . "</td>
                    <td>". fmto_fecha($registro['fecha_baja']) . "</td>
                </tr>
            ";

            $total_registros++;
        }


        $barra_navegacion = Template::navegacion($total_registros,$pagina, 'prueba');


        return "
            <table class=\"table\">
            <thead>
                <tr>
                <th scope=\"col\">#</th>
                <th scope=\"col\">Nombre</th>
                <th scope=\"col\">Numero</th>
                <th scope=\"col\">Genero</th>
                <th scope=\"col\">Opcion</th>
                <th scope=\"col\">Activo</th>
                <th scope=\"col\">Fecha Alta</th>
                <th scope=\"col\">Fecha Baja</th>
                </tr>
            </thead>
            <tbody>
            {$listado_prueba}
            </tbody>
            </table>
            {$barra_navegacion}
            <a onclick=\"fetchJSON('/?seccion=prueba&oper=alta&modo=ajax');return false\" data-bs-toggle=\"modal\" data-bs-target=\"#ventanaModal\" class=\"btn btn-primary\"><i class=\"bi bi-file-earmark-plus\"></i> Alta prueba</a>
            ";

    }



}