<?php
session_start();
include 'header.php'; 

$produtos = [
    ["id" => 1, "nome" => "Bolo de Chocolate", "preco" => 30.00, "img" => "imagens/bolo.png"],
    ["id" => 2, "nome" => "Brigadeiro", "preco" => 2.50, "img" => "imagens/brigadeiro.png"],
    ["id" => 3, "nome" => "Cupcake", "preco" => 5.00, "img" => "imagens/cupcake.png"]
]; 
?>
<!DOCTYPE html>
<html>
<head>
    <title>Produtos - Delícias do Mirandinha</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

   

<div style="display:flex; flex-wrap:wrap; justify-content:center;">
<?php foreach ($produtos as $p): ?>
    <div class="produto">
        <img src="<?= $p['img'] ?>" width="150"><br>
        <b><?= $p['nome'] ?></b><br>
        R$ <?= number_format($p['preco'], 2, ',', '.') ?><br>
<div class="avaliacao">
  <span data-valor="1">😍</span>
  <span data-valor="0">🙁</span>
</div>
<p class="resultado"></p>

        <form method="post" action="add_carrinho.php">
            <input type="hidden" name="id" value="<?= $p['id'] ?>">
            <input type="hidden" name="nome" value="<?= $p['nome'] ?>">
            <input type="hidden" name="preco" value="<?= $p['preco'] ?>">
            <button type="submit">Adicionar ao Carrinho</button>
        </form>
    </div>
<?php endforeach; ?>
</div>
 <script>
    document.querySelectorAll(".produto").forEach(produto => {
        const emojis = produto.querySelectorAll(".avaliacao span");
        const resultado = produto.querySelector(".resultado");

        emojis.forEach(emoji => {
            emoji.addEventListener("click", function() {
                emojis.forEach(e => e.classList.remove("selecionado")); // remove seleção
                this.classList.add("selecionado");

                let valor = this.getAttribute("data-valor");
                if (valor == "1") {
                    resultado.textContent = "Obrigado! Ficamos felizes 😍";
                } else {
                    resultado.textContent = "Poxa 😔 vamos melhorar!";
                }

                // Faz a mensagem sumir após 3 segundos
                setTimeout(() => {
                    resultado.textContent = "";
                }, 3000);
            });
        });
    });
</script>

</body>
</html>

</body>
</html>
