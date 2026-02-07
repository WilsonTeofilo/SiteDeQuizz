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


<form action="anime1P8.php" method="post">
    <div class="cards">
    <h1>Qual é o nome do "segundo filho" em Spy family?</h1>

    <div class="card"> <img src="https://p2.trrsf.com.br/image/fget/cf/540/960/smart/images.terra.com/2023/01/31/damian-desmond-1hbaz3gb80j03.jpeg" alt=""></div>
<label for="A">A - William Teofilo </label>
<input type="radio" name="a1q1" id="A" value="a" required>

<label for="B">B - Loid Forger</label>
<input type="radio" name="a1q1" id="B" value="b" required>

<label for="C">C - Theodore fedor </label>
<input type="radio" name="a1q1" id="C" value="c" required>

<label for="D">D - Damian Desmond</label>
<input type="radio" name="a1q1" id="D" value="d" required>
<div class="botoes">
<input class="butao"  type="submit" name="Entrar" value="Responder">

</div>
</div>
</form>
    
</body>
</html>