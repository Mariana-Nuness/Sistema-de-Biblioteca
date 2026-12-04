<?php
$paginaAtual = $paginaAtual ?? '';
?>
<header>
    <div class="logo">Biblioteca</div>
    <nav>
        <a href="listar.php"<?= $paginaAtual === 'principal' ? ' class="ativo"' : '' ?>>Tela principal</a>
        <a href="cadastro.php"<?= $paginaAtual === 'cadastro' ? ' class="ativo"' : '' ?>>Cadastrar livros</a>
        <a href="emprestimos.php"<?= $paginaAtual === 'emprestimos' ? ' class="ativo"' : '' ?>>Empréstimos</a>
        <a href="sair.php" id="link-sair">Sair</a>
    </nav>
</header>
