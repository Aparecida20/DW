<?php
// Arquivo: login.php
session_start();
include('conexao.php'); // Chama o arquivo que criamos acima

$usuario = $_POST['usuario'];
$senha = $_POST['senha'];

$stmt = $conn->prepare("SELECT id FROM usuario WHERE nome = ? AND senha = ?");
$stmt->bind_param("ss", $usuario, $senha);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $_SESSION['logado'] = true;
    header("Location: links.php");
} else {
    echo "Usuário ou senha incorretos. <a href='index.html'>Tentar novamente</a>";
}
$stmt->close();
$conn->close();
?>
