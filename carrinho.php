<?php
session_start();

?>
<?php include 'header.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Carrinho - Delícias do Mirandinha</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>🛒 Carrinho de Compras</h1>
    <a href="produtos.php">Voltar para Produtos</a>
</header>

<?php if (!isset($_SESSION['carrinho']) || empty($_SESSION['carrinho'])): ?>
    <p style="text-align:center; padding:20px;">Seu carrinho está vazio.</p>
<?php else: ?>
    <table border="1" style="width:80%; margin:20px auto; text-align:center;">
        <tr>
            <th>Produto</th>
            <th>Preço</th>
            <th>Quantidade</th>
            <th>Total</th>
            <th>Ação</th>
        </tr>
        <?php 
        $totalGeral = 0;
        foreach ($_SESSION['carrinho'] as $id => $item):
            $total = $item['preco'] * $item['quantidade'];
            $totalGeral += $total;
        ?>
        <tr>
            <td><?= $item['nome'] ?></td>
            <td>R$ <?= number_format($item['preco'], 2, ',', '.') ?></td>
            <td><?= $item['quantidade'] ?></td>
            <td>R$ <?= number_format($total, 2, ',', '.') ?></td>
            <td><a href="rem_carrinho.php?id=<?= $id ?>">Remover</a></td>
        </tr>
        <?php endforeach; ?>
        <tr>
            <td colspan="3"><strong>Total Geral</strong></td>
            <td colspan="2"><strong>R$ <?= number_format($totalGeral, 2, ',', '.') ?></strong></td>
        </tr>
    </table>
    <div style="text-align:center;">
        <a href="conf_compra.php"><button>Confirmar Compra</button></a>
    </div>
<?php endif; ?>

</body>
</html>
