<?php
$c = new mysqli('localhost', 'root', '', 'lanzarote_database');
$res = $c->query('DESCRIBE usuarios');
while($row = $res->fetch_array()) {
    echo $row[0].' '.$row[1].PHP_EOL;
}
