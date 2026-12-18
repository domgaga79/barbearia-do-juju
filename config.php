<?php

date_default_timezone_set('America/Bahia');

$host = 'localhost';
$user = 'SEU_USUARIO'; 

$pass = 'SUA_SENHA';     

$db   = 'SEU_BANCO';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
?>