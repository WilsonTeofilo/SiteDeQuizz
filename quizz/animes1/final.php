<?php 
session_start();


if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['a1q1'] === 'b')){
    $_SESSION['acertos'] ++;


 
}
    $acerto = $_SESSION['acertos'];

if(isset($_POST['Voltar']) && $_POST['Voltar'] === "Menu Quizz"){
    header("Location: ../selecoes.php");
    session_unset();
    session_destroy();
    exit;}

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


<form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post">
<h1> <?php echo "total de acertos : $acerto"; ?> </h1>

<div class="botoes">
<input class="butao"  type="submit" name="Voltar" value="Menu Quizz">

</div>
</form>
    
</body>
</html>