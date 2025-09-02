<?php
$host = "localhost";
$user = "root"; // Usuário do MySQL
$pass = "";     // Senha do MySQL
$db = "confeitaria";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
?>
