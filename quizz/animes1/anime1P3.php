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


<form action="anime1P4.php" method="post">
    <div class="cards">
    <h1>Em Hunter x Hunter, qual tipo de Nen é considerado o mais raro?</h1>

    <div class="card"> <img src="https://m.media-amazon.com/images/M/MV5BNDBiMzMyMWItNDFkYy00MjBmLTk2ZDAtYmE2N2U4YzFlZDRmXkEyXkFqcGc@._V1_.jpg" alt=""></div>
<label for="A">A - Materialização </label>
<input type="radio" name="a1q1" id="A" value="a" required>

<label for="B">Reforço</label>
<input type="radio" name="a1q1" id="B" value="b" required>

<label for="C">C - Especializaçãos</label>
<input type="radio" name="a1q1" id="C" value="c" required>

<label for="D">D - Emissão</label>
<input type="radio" name="a1q1" id="D" value="d" required>
<div class="botoes">
<input class="butao"  type="submit" name="Entrar" value="Responder">

</div>
</div>
</form>
    
</body>
</html>