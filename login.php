<?php
session_start();
include 'header.php'; 

include "conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM usuarios WHERE usuario='$usuario' AND senha='$senha'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $_SESSION['usuario'] = $usuario;
        header("Location: index.php");
    } else {
        echo "Usuário ou senha incorretos!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Delícias do Mirandinha</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2 style="text-align:center;">Login</h2>
<form method="post" style="text-align:center;">
    <input type="text" name="usuario" placeholder="Usuário" required><br><br>
    <input type="password" name="senha" placeholder="Senha" required><br><br>
    <button type="submit">Entrar</button>
</form>
<p style="text-align:center;">
    Não tem conta? <a href="register.php">Crie uma.</a>
</p>
</body>
</html>
