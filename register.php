<?php
include "conexao.php";
 include 'header.php'; 


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $usuario = $_POST['usuario'];
    $senha = $_POST['senha'];
    $cpf = $_POST['cpf'];

    $sql = "INSERT INTO usuarios (email, usuario, senha, cpf) VALUES ('$email', '$usuario', '$senha', '$cpf')";
    if ($conn->query($sql) === TRUE) {
        echo "Conta criada com sucesso! <a href='login.php'>Fazer login</a>";
    } else {
        echo "Erro: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Registrar - Delícias do Mirandinha</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2 style="text-align:center;">Criar Conta</h2>
<form method="post" style="text-align:center;">
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="text" name="usuario" placeholder="Usuário" required><br><br>
    <input type="password" name="senha" placeholder="Senha" required><br><br>
    <input type="text" name="cpf" placeholder="CPF" required><br><br>
    <button type="submit">Registrar</button>
</form>
</body>
</html>
