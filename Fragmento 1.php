<?php
// usuarios.php - versión "sucia"
$conn = new mysqli("localhost","root","","mi_bd");
$sql = "SELECT * FROM usuarios";
$res = $conn->query($sql);
echo "<ul>";
while($row = $res->fetch_assoc()){
    echo "<li>".$row['nombre']." - ".$row['email']."</li>";
}
echo "</ul>";
$conn->close();
?>
