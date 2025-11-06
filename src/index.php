<?php
require_once './model/Connetion.php';

$conection = new Conecction();
$conn = $conection->getConnetion();

if ($conn) {
    $query = $conn->query("SELECT VERSION() as version");
    $result = $query->fetch(PDO::FETCH_ASSOC);
    echo "<h1>Hola Mundo</h1>";
    echo "<h1>Versión de la base de datos: " . $result['version'] . "</h1>";
} else {
    echo "<h1>Error al conectar con la base de datos</h1>";
}
?>
