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


<form action="final.php" method="post">
    <div class="cards">
    <h1>Em que ano o escritor de "bersker", Kentaro Miura faleceu ?</h1>

    <div class="card"> <img src="https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEjeKqQhoiq8vgp2KFv7mFKJFNa8aq1ozKPabyA0xs-nKNuL6nwjm3deku7VDYpUmGdA1qmmj9EQsrwZa0Fo43EtN53OeN37LsrJ1QyUAA5Lar6coJjAQsEoj3k1i0prEtRvJfEEZy7DNa6Y/s16000/km_bskr01.jpg" alt=""></div>
<label for="A">A - 2019</label>
<input type="radio" name="a1q1" id="A" value="a" required>

<label for="B">B - 2021 </label>
<input type="radio" name="a1q1" id="B" value="b" required>

<label for="C">C - 2023 </label>
<input type="radio" name="a1q1" id="C" value="c" required>

<label for="D">D - 2025 </label>
<input type="radio" name="a1q1" id="D" value="d" required>
<div class="botoes">
<input class="butao" type="submit" name="Entrar" value="Responder">

</div>
</div>
</form>
    
</body>
</html>