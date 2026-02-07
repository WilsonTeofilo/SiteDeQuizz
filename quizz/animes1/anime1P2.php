<?php 
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['a1q1'] === 'c')){
    $_SESSION['acertos'] +=1;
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


<form action="anime1P3.php" method="post">
    <div class="cards">
    <h1>Em Attack on Titan, qual destes personagens não herdou um Titã?</h1>

    <div class="card"> <img src="https://sm.ign.com/ign_br/screenshot/default/36626_c6xt.jpg" alt=""></div>
<label for="A">A - Grisha Yeager </label>
<input type="radio" name="a1q1" id="A" value="a" required>

<label for="B">B - Kenny Ackerman</label>
<input type="radio" name="a1q1" id="B" value="b" required>

<label for="C">C - Porco Galliard</label>
<input type="radio" name="a1q1" id="C" value="c" required>

<label for="D">D - Uri Reiss</label>
<input type="radio" name="a1q1" id="D" value="d" required>
<div class="botoes">
<input class="butao"  type="submit" name="Entrar" value="Responder">

</div>
</div>
</form>
    
</body>
</html>