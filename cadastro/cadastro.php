<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../estilo.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Document</title>
</head>
<body>
    

<form action="<?php echo  htmlspecialchars($_SERVER['PHP_SELF'])?>" method="post">

<label for="name"> USERNAME:</label>
<input type="text" name="login" required maxlength="20" autocomplete="off">
<label for="senha"> SENHA:</label>
<input type="password" name="senha" required maxlength="21">
<label for="confirmas">CONFIRME A SENHA</label>
<input type="password" name="confirmas" required maxlength="21">


<input class="butao" type="submit" name="Cadastrar" value="Cadastrar">

</form>

</body>
</html>