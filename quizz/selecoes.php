<?php 
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['Sair']))){
    session_unset();
    session_destroy();
    header ("Location: ../index.php");
    exit;   
}



if ($_SERVER['REQUEST_METHOD'] ==='POST'&& (isset($_POST['Play']))){
$escolha = $_POST['escolha'];

if ($escolha === 'animes'){
    $_SESSION['acertos'] = 0;
header("Location: animes1/anime1.php");
exit;
    
}

}

?>


<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../estilo.css">
    <title>Document</title>
</head>
<body>

<form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
<h1>SELECIONE O QUIZZ</h1>

<div class="cards">
    <div class="card"> 
    <img src="https://assetsio.gnwcdn.com/-1572862003955.jpg?width=1200&height=900&fit=crop&quality=100&format=png&enable=upscale&auto=webp">
    <label for="animeid">Animes</label>
<input type="radio" name="escolha" value="animes" id="animeid" readonly>
</div>


<div class="card"> 
    <img src="https://www.itexperts.com.br/wp-content/uploads/2024/04/04110324/tecnologia-na-educacao-1920x1000-c-default.png">
    <label for="tecnologiaid">Tecnologia</label>
<input type="radio" name="escolha" value="tecnologia" id="tecnologiaid">
</div>


    <div class="card"> 
    <img src="https://institucional.upis.br/blog/wp-content/uploads/2019/05/geografia-o-que-e-estuda-saiba-toda-historia.jpg">
    <label for="geografiaid">Geografia</label>
<input type="radio" name="escolha" value="geografia" id="geografiaid">
</div>


    <div class="card"> 
    <img src="https://otempo.scene7.com/is/image/sempreeditora/tecnologia%20e%20games-os-jogos-mais-vendidos-de-todos-os-tempos-e-o-que-os-tornaram-sucessos-1739840818?qlt=90&ts=1739840914511&dpr=off">
    <label for="jogosid">Jogos</label>
<input type="radio" name="escolha" value="Jogos" id="jogosid">
</div>
</div>


<div class="botoes">
<input class="butao"  type="submit" name="Play" value="Play">
<input class="butao"  type="submit" name="Sair" value="Sair">

</div>

</form>
    
</body>
</html>