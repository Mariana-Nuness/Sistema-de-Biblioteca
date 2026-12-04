<?php

require_once __DIR__ . '/includes/conexao.php';

if (!empty($_SESSION['admin_id'])) {
    header('Location: listar.php');
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = trim($_POST['senha'] ?? '');

    if ($email === '' || $senha === '') {
        $erro = 'Preencha o e-mail e a senha para entrar no sistema.';
    } else {
        $stmt = $conexao->prepare('SELECT id, senha FROM admin WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $admin = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($admin && senhaConfere($senha, $admin['senha'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int) $admin['id'];
            header('Location: listar.php');
            exit;
        }

        $erro = 'E-mail ou senha incorretos.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca - Login</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>

<body class="pagina-login">

    <div class="formulario">
        <form id="form-login" method="post" action="login.php">
            <h1>Entrar</h1>

            <?php if ($erro !== ''): ?>
                <p class="aviso-erro"><?= e($erro) ?></p>
            <?php endif; ?>

            <label>
                E-mail
                <input type="email" id="email" name="email" placeholder="seu@email.com" value="<?= e($_POST['email'] ?? '') ?>" required>
            </label>

            <label>
                Senha
                <input type="password" id="senha" name="senha" placeholder="••••••••" required>
            </label>

            <button type="submit">Entrar</button>
        </form>
    </div>

    <div class="imagem">
        <img src="imagens/Estante.jpg" alt="Imagem de fundo">
    </div>
</body>

</html>
