<?php
session_start();
 include 'header.php'; 


if (!isset($_SESSION['carrinho']) || empty($_SESSION['carrinho'])) {
    echo "<p style='text-align:center;'>Seu carrinho está vazio! <a href='produtos.php'>Voltar</a></p>";
    exit;
}

// Aqui poderia salvar a compra no banco de dados, mas para simplificar vamos só limpar o carrinho
$_SESSION['carrinho'] = [];

?>
<!DOCTYPE html>
<html>
<head>
    <title>Compra Confirmada - Delícias do Mirandinha</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2 style="text-align:center; padding:20px;">✅ Compra confirmada com sucesso!</h2>
    <p style="text-align:center;">Obrigado por comprar na <strong>Delícias do Mirandinha</strong>!</p>
    <div style="text-align:center;">
        <a href="index.php"><button>Voltar para a Página Inicial</button></a>
    </div>
</body>
</html>