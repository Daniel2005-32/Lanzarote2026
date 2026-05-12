<?php

class Number extends Elemento
{
    public function pintar()
    {
        $this->previo_pintar();
        
        $valor = Campo::val($this->nombre) ?? '';
        $placeholder_attr = ($this->placeholder === false) ? '' : 'placeholder="' . Idioma::lit('placeholder'.$this->nombre) . '"';

        return "
            {$this->previo_envoltorio}
                {$this->literal_error}
                <input {$this->disabled} value=\"{$valor}\" name=\"{$this->nombre}\" type=\"number\" class=\"{$this->style} form-control\" id=\"id{$this->nombre}\" {$placeholder_attr}>
            {$this->post_envoltorio}
        ";
    }

    public function validar()
    {
        $valor = Campo::val($this->nombre);
        if (Campo::val('paso') && empty($valor)) {
            $this->error = true;
            Formulario::$numero_errores++;
        }
    }
}
