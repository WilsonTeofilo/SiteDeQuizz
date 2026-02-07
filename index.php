<?php
session_start();

// Inicializa a "lista" de usuários caso ela ainda não exista na sessão
if (!isset($_SESSION['usuarios'])) {
    $_SESSION['usuarios'] = [
        "augusto" => "jeromel",
        "semamor" => "semcapa",
        "adrya"   => "garrafinha",
        "Veigh"   => "romantico",
        "bolacha" => "adria"
    ];
}

$mensagem = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['Entrar'])) {
        $user = $_POST['login'];
        $pass = $_POST['senha'];

        // Verifica se o usuário existe e se a senha confere
        if (isset($_SESSION['usuarios'][$user]) && $_SESSION['usuarios'][$user] === $pass) {
            $_SESSION['logado'] = $user;
            header("Location: quizz/selecoes.php");
            exit;
        } else {
            $mensagem = "Usuário ou senha incorretos!";
        }
    }

    if (isset($_POST['Cadastrar'])) {
        header("Location: cadastro/cadastro.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="estilo.css">
    <title>Login</title>
</head>
<body>
    <form action="index.php" method="post">
        <h1>LOGIN</h1>
        <?php if ($mensagem): ?>
            <p style="color: #ff3b3b; text-align: center; font-weight: bold;"><?php echo $mensagem; ?></p>
        <?php endif; ?>

        <label>USERNAME:</label>
        <input type="text" name="login" required maxlength="20" autocomplete="off">
        
        <label>SENHA:</label>
        <input type="password" name="senha" required maxlength="21">
        
        <div class="botoes">
            <input class="butao" type="submit" name="Entrar" value="Entrar">
            <input class="butao" type="submit" name="Cadastrar" value="Cadastrar">
        </div>
    </form>
</body>
</html>