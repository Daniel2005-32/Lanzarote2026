<?php
require_once "includes/bbdd/bbdd.php";
$bbdd = BBDD::getInstancia();
$c = $bbdd->getConexion();
$res = $c->query('SHOW TABLES');
if (!$res) die("Query failed: " . $c->error);
while($row = $res->fetch_array()) {
    echo $row[0].PHP_EOL;
}
