<?php
session_start();

$mensagem = "";
$sucesso = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btnRegistrar'])) {
    $novoUser = $_POST['login'];
    $novaSenha = $_POST['senha'];
    $confirma = $_POST['confirmas'];

    // 1. Verificar se as senhas batem
    if ($novaSenha !== $confirma) {
        $mensagem = "As senhas não coincidem!";
    } 
    // 2. Verificar se o usuário já existe no array da sessão
    elseif (isset($_SESSION['usuarios'][$novoUser])) {
        $mensagem = "Erro: Este usuário já existe!";
    } 
    // 3. Se estiver tudo OK, adiciona ao array
    else {
        $_SESSION['usuarios'][$novoUser] = $novaSenha;
        $mensagem = "Cadastro realizado com sucesso!";
        $sucesso = true;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../estilo.css">
    <title>Cadastro</title>
</head>
<body>
    <form action="cadastro.php" method="post">
        <h1>CADASTRO</h1>
        
        <?php if ($mensagem): ?>
            <p style="color: <?php echo $sucesso ? '#00ff00' : '#ff3b3b'; ?>; text-align: center;">
                <?php echo $mensagem; ?>
            </p>
        <?php endif; ?>

        <label>USERNAME:</label>
        <input type="text" name="login" required maxlength="20">

        <label>SENHA:</label>
        <input type="password" name="senha" required maxlength="21">

        <label>CONFIRME A SENHA:</label>
        <input type="password" name="confirmas" required maxlength="21">

        <input class="butao" type="submit" name="btnRegistrar" value="Cadastrar" style="width: 100%;">
        
        <p style="text-align: center; margin-top: 10px;">
            <a href="../index.php" style="color: white; text-decoration: none; font-size: 14px;">← Voltar para Login</a>
        </p>
    </form>
</body>
</html>