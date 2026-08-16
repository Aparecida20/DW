<?php
// Arquivo: conexao.php
$host = "localhost";
$usuario_db = "root";
$senha_db = "";
$banco = "sistema_links";

$conn = new mysqli($host, $usuario_db, $senha_db, $banco);

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
?>