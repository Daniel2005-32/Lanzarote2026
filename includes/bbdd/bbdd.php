<?php
    require_once __DIR__ . "/../env.php";

    class BBDD{
        private static $instancia = null;

        private mysqli $conexion;

        private string $host;
        private string $usuario;
        private string $password;
        public  static string $baseDatos;

        private function __construct()
        {
            $this->host      = $_ENV['DB_HOST'] ?? 'localhost';
            $this->usuario   = $_ENV['DB_USERNAME'] ?? 'root';
            $this->password  = $_ENV['DB_PASSWORD'] ?? '';
            self::$baseDatos = $_ENV['DB_DATABASE'] ?? 'lanzarote_database';

            $this->conexion = new mysqli(
                 $this->host
                ,$this->usuario
                ,$this->password
                ,self::$baseDatos
            );

            if($this->conexion->connect_error){
                die("Error de conexión: " . $this->conexion->connect_error);
            }

            $this->conexion->set_charset("utf8mb4");
        }

        public static function getInstancia(): BBDD {

            if (self::$instancia == null){
                self::$instancia = new BBDD();
            }

            return self::$instancia;
        }

        public function getConexion(): mysqli {
            return $this->conexion;
        }

        public function __clone(){}
        
    }

    


    #$bbdd::$instancia;
