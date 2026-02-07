<?php 
session_start();
$login = ["augusto","semamor","adrya","Veigh","bolacha"];
$senha = ["jeromel","semcapa","garrafinha","romantico","adria"];

if ($_SERVER['REQUEST_METHOD']=== 'POST' && (isset($_POST['Entrar']))){
$user = $_POST['login'];
$password = $_POST['senha'];

for ($cont=0; $cont<count($login); $cont++){
    if ($user === $login[$cont] && $password === $senha[$cont] ){
    $_SESSION['logado'] = $login[$cont];
    header("Location: quizz\selecoes.php");
    exit;
    }

}
}

if ($_SERVER['REQUEST_METHOD']=== 'POST' && $user != $login){
        echo "<h1>Usuário ou senha incorreto/ não cadastrado</h1>"; 
}

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['Cadastrar'])){
    header("Location: cadastro\cadastro.php");
    exit;
}

?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo.css">
    <title>Document</title>
</head>
<body>

<form action="<?php echo  htmlspecialchars($_SERVER['PHP_SELF'])?>" method="post">

<label for="name"> USERNAME:</label>
<input type="text" name="login" required maxlength="20" autocomplete="off">
<label for="senha"> SENHA:</label>
<input type="password" name="senha" required maxlength="21">
 
<div class="botoes">
<input class="butao"  type="submit" name="Entrar" value="Entrar">
<input class="butao" type="submit" name="Cadastrar" value="Cadastrar">
</div>

</form>
    
</body>
</html>