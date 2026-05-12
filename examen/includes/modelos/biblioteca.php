<?php


class Biblioteca extends Base
{
    function __construct()
    {
        $this->tabla = 'biblioteca'; 
    }
    
    function buscarLibros($busqueda)
    {
        if (empty($busqueda)) {
            // Si no hay búsqueda, devolver todos los libros (limitado)
            return $this->get_rows([
                'limit' => 50,
                'order' => 'titulo ASC'
            ]);
        }
        
        // Si hay búsqueda, buscar en todos los campos
        $sql = "
            SELECT * 
            FROM biblioteca  
            WHERE titulo LIKE '%{$busqueda}%' 
            OR autor LIKE '%{$busqueda}%' 
            OR isbn LIKE '%{$busqueda}%'
            OR genero LIKE '%{$busqueda}%'
            ORDER BY titulo ASC
            LIMIT 100
        ";
        
        $query = new Query($sql);
        
        $resultados = [];
        while ($registro = $query->recuperar()) {
            $resultados[] = $registro;
        }
        
        return $resultados;
    }
    
    function getLibrosDisponibles()
    {
        return $this->get_rows([
            'where' => ['disponible' => '1'],
            'order' => 'titulo ASC'
        ]);
    }
    
    function getLibrosPrestados()
    {
        return $this->get_rows([
            'where' => ['disponible' => '0'],
            'order' => 'titulo ASC'
        ]);
    }

    public function insertar($datos)
    {
        try {
            $campos = [];
            $valores = [];
            
            foreach ($datos as $campo => $valor) {
                $campos[] = $campo;
                $valores[] = "'" . addslashes($valor) . "'";
            }
            
            $sql = "INSERT INTO " . $this->tabla . " (" . implode(', ', $campos) . ") 
                    VALUES (" . implode(', ', $valores) . ")";
            
            $query = new Query($sql);
            $query->ejecutar();
            
            return true;
        } catch (Exception $e) {
            error_log("Error al insertar libro: " . $e->getMessage());
            return false;
        }
    }
}
?>