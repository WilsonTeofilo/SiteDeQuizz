<?php 
session_start();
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


<form action="anime1P2.php" method="post">
    <div class="cards">
    <h1>Em One Piece, o que representa o “Will of D.”?</h1>

    <div class="card"> <img src="https://i.pinimg.com/1200x/fb/0f/99/fb0f996251e2a15f52403df655c0f813.jpg" alt=""></div>
<label for="A">A - Um título pirata antigo </label>
<input type="radio" name="a1q1" id="A" value="a" required>

<label for="B">B - Um traço genético sem significado</label>
<input type="radio" name="a1q1" id="B" value="b" required>

<label for="C">C - Uma ideologia herdada ligada à liberdade e oposição aos deuses</label>
<input type="radio" name="a1q1" id="C" value="c" required>

<label for="D">D - Uma organização secreta</label>
<input type="radio" name="a1q1" id="D" value="d" required>

 
<div class="botoes">
<input class="butao"  type="submit" name="Responde" value="Responder">

</div>

</div>
</div>
</form>
    
</body>
</html>