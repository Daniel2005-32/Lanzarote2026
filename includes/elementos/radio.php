<?php

class Radio extends Elemento
{
    public function pintar()
    {
        $this->previo_pintar();
        
        $valor_actual = Campo::val($this->nombre) ?? '';
        $opciones_html = '';

        if ($this->options) {
            foreach ($this->options as $valor => $texto) {
                $checked = ($valor == $valor_actual) ? 'checked' : '';
                $id_radio = "{$this->nombre}_{$valor}";
                $opciones_html .= "
                    <div class=\"form-check\">
                        <input class=\"form-check-input\" type=\"radio\" name=\"{$this->nombre}\" id=\"{$id_radio}\" value=\"{$valor}\" {$checked} {$this->disabled}>
                        <label class=\"form-check-label\" for=\"{$id_radio}\">
                            {$texto}
                        </label>
                    </div>";
            }
        }

        return "
            <div class=\"mb-3\">
                <label class=\"form-label d-block\">" . Idioma::lit($this->nombre) . "</label>
                {$this->literal_error}
                {$opciones_html}
            </div>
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
