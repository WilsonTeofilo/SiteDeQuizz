<?php 
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['a1q1'] === 'a')){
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


<form action="anime1P6.php" method="post">
    <div class="cards">
    <h1>Qual o nome da bankai do capitão geral Yamamoto?</h1>

    <div class="card"> <img src="https://wallpapercave.com/wp/wp13721344.jpg" alt=""></div>
<label for="A">A - Ryūjin Jakka </label>
<input type="radio" name="a1q1" id="A" value="a" required>

<label for="B">B - Zanka no Tachi</label>
<input type="radio" name="a1q1" id="B" value="b" required>

<label for="C">C - Tensa Zangetsu</label>
<input type="radio" name="a1q1" id="C" value="c" required>

<label for="D">D - Senbouzakura kageyoshi</label>
<input type="radio" name="a1q1" id="D" value="d" required>
<div class="botoes">
<input class="butao"  type="submit" name="Entrar" value="Responder">

</div>
</div>
</form>
    
</body>
</html>