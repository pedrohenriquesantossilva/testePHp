<?php
$host = "localhost";
$user = "root"; // seu usuário
$pass = "";     // sua senha
$db   = "pedro_henrique";  // seu banco de dados

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

date_default_timezone_set('America/Sao_Paulo');
?>
