<?php 
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['a1q1'] === 'b')){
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


<form action="anime1P7.php" method="post">
    <div class="cards">
    <h1>em fumetsu no anata, Qual o nome do cachorro que fushi reencarna no primeiro EP?</h1>

    <div class="card"> <img src="https://i.pinimg.com/736x/94/26/7b/94267bad1b0f590f4bf6d429e28eb817.jpg" alt=""></div>
<label for="A">A - Alberto </label>
<input type="radio" name="a1q1" id="A" value="a" required>

<label for="B">B - Ruan</label>
<input type="radio" name="a1q1" id="B" value="b" required>

<label for="C">C - Fushinho</label>
<input type="radio" name="a1q1" id="C" value="c" required>

<label for="D">D - Joaan</label>
<input type="radio" name="a1q1" id="D" value="d" required>
<div class="botoes">
<input class="butao"  type="submit" name="Entrar" value="Responder">

</div>
</div>
</form>
    
</body>
</html>