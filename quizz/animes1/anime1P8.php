<?php 
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['a1q1'] === 'd')){
    $_SESSION['acertos']  +=1;;
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<link rel="stylesheet" href="../../estilo.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Document</title>
</head>
<body>


<form action="anime1P9.php" method="post">
    <div class="cards">
    <h1>Qual é o poder do Utensílios Personalíssimos de Rudo</h1>

    <div class="card"> <img src="https://criticalhits.com.br/wp-content/uploads/2025/07/Gachiakuta-8.webp" alt=""></div>
<label for="A">A - Transformar outros objetos em arma</label>
<input type="radio" name="a1q1" id="A" value="a" required>

<label for="B">B - Roubar outros Utensílios Personalíssimos </label>
<input type="radio" name="a1q1" id="B" value="b" required>

<label for="C">C - Cria-se outros objetos atráves do seu utensílio </label>
<input type="radio" name="a1q1" id="C" value="c" required>

<label for="D">D - Dispara Raios </label>
<input type="radio" name="a1q1" id="D" value="d" required>
<div class="botoes">
<input class="butao"  type="submit" name="Entrar" value="Responder">

</div>
</div>
</form>
    
</body>
</html>