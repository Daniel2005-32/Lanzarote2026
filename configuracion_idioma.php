<?php

if (isset($_POST['idioma'])) {
    setcookie('idioma', $_POST['idioma'], time() + 7 * 60 * 60 * 24, '/');
    header('Location: ./?seccion=configuracion');
    exit;
}

header('Location: ./');
exit;
