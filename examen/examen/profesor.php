<?php
class Profesor extends Base
{
    function __construct()
    {
        $this->tabla = 'usuarios';
    }
    

    public function getCursos()
    {
        $query = new Query();
        return $query->select('cursos', ['id', 'nombre']);
    }
    

    
    
}