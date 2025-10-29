<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mi_tienda";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

$sql = "SELECT * FROM equipo";
$result = $conn->query($sql);
$equipo = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $equipo[] = $row;
    }
}

$conn->close();

header('Content-Type: application/json');
echo json_encode($equipo);
?>