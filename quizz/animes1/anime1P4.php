<?php 
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['a1q1'] === 'c')){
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


<form action="anime1P5.php" method="post">
    <div class="cards">
    <h1>Em Naruto Shippuden, qual foi o primeiro Hokage a morrer em combate?</h1>

    <div class="card"> <img src="https://criticalhits.com.br/wp-content/uploads/2025/04/hokages.webp" alt=""></div>
<label for="A">A - Hashirama Senju </label>
<input type="radio" name="a1q1" id="A" value="a" required>

<label for="B">B - Tobirama Senju</label>
<input type="radio" name="a1q1" id="B" value="b" required>

<label for="C">C - Hiruzen Sarutobi </label>
<input type="radio" name="a1q1" id="C" value="c" required>

<label for="D">D - Minato Namikaze </label>

<input type="radio" name="a1q1" id="D" value="d" required>
<div class="botoes">
<input class="butao"  type="submit" name="Entrar" value="Responder">

</div>
</div>
</form>
    
</body>
</html>