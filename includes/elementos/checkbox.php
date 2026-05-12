<?php
class Checkbox extends Elemento
{
    function __construct($datos = [])
    {
        $datos['type'] = 'checkbox';
        parent::__construct($datos);
    }

    function pintar()
    {
        $this->previo_pintar();
        

        
        $valor_actual = Campo::val($this->nombre);
        $checked = ($valor_actual == '1' || $valor_actual === true) ? 'checked' : '';
        
        $id = $this->id_personalizado ?? 'id_' . $this->nombre;
        
        $hidden = "<input type='hidden' name='{$this->nombre}' value='0'>";
        $checkbox = "<input type='checkbox' name='{$this->nombre}' id='{$id}' value='1' {$checked} {$this->disabled} class='form-check-input'>";

        return "
            {$this->previo_envoltorio}
                {$this->literal_error}
                <div class='form-check'>
                    {$hidden}
                    {$checkbox} 
                    <label class='form-check-label' for='{$id}'>".Idioma::lit($this->nombre)."</label>
                </div>
            {$this->post_envoltorio}
        ";
    }



    function validar()
    {

    }
}