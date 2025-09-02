<?php session_start(); 
include 'header.php'; 
?>
<!DOCTYPE html>
<html>

<body>


<div class="carrossel" id="carrossel">
  <div class="slides">
    <div class="slide"><img src="imagens/bolo.png" alt="bolo"></div>
    <div class="slide"><img src="imagens/brigadeiro.png" alt="Brigadeiro"></div>
    <div class="slide"><img src="imagens/cupcake.png" alt="cupcake"></div>
    <!-- adicione mais .slide se quiser -->
  </div>

  <button class="nav prev" aria-label="Anterior">‹</button>
  <button class="nav next" aria-label="Próximo">›</button>

  <div class="indicators" aria-hidden="true"></div>
</div>

<h2 style="text-align:center; padding:20px;">Bem-vindo à melhor confeitaria da cidade!</h2>
<script src="script.js"></script>
</body>
</html>
