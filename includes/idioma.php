<?php


class Idioma
{
    private static $instancia = null;

    public static $lit = array();


    private function __construct($idioma = null)
    {
        if ($idioma === null) {
            $idioma = $_COOKIE['idioma'] ?? 'ES';
        }

        $archivo = strtolower($idioma) . '.txt';
        $path = dirname(__DIR__) . '/lang/' . $archivo;

        // Fallback a español si el archivo no existe
        if (!file_exists($path)) {
            $path = dirname(__DIR__) . '/lang/es.txt';
        }

        $descriptor = @fopen($path,'r');
        if($descriptor)
        {
    
            while ($linea = fgets($descriptor))
            {
                $linea = trim($linea);
                if (empty($linea) || strpos($linea, ':') === false) continue;

                $partes_linea = explode(':',$linea, 2);

                if (isset($partes_linea[1])) {
                    self::$lit[trim($partes_linea[0])] = trim($partes_linea[1]);
                }
              
            }
            fclose($descriptor);
        }

        
    }


    public static function getInstancia(): Idioma {

        if (self::$instancia == null){
            self::$instancia = new Idioma();
        }

        return self::$instancia;
    }

    static function lit($campo)
    {
        self::getInstancia();
        return self::$lit[$campo] ?? "[$campo]";
    }

    public function __clone(){}



}