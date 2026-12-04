<?php

require_once __DIR__ . '/includes/auth.php';

$livros = $conexao->query('SELECT id, titulo, autor, genero, classificacao, editora, capa FROM livros WHERE emprestado = 0 ORDER BY titulo')->fetch_all(MYSQLI_ASSOC);
$paginaAtual = 'principal';
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca - Tela Principal</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>

<body>
    <?php require __DIR__ . '/includes/menu.php'; ?>

    <main>
        <h1 class="titulo-secao">Acervo de Livros</h1>
        <?php require __DIR__ . '/includes/aviso.php'; ?>

        <div class="barra-pesquisa">
            <input type="text" id="pesquisa" placeholder="Pesquisar título do livro...">
            <button type="button" id="btn-buscar">Buscar</button>
        </div>

        <div class="filtros" id="filtros">
            <button type="button" class="filtro-btn ativo" data-genero="todos">Todos</button>
            <button type="button" class="filtro-btn" data-genero="Romance">Romance</button>
            <button type="button" class="filtro-btn" data-genero="Fantasia">Fantasia</button>
            <button type="button" class="filtro-btn" data-genero="Ficção Científica">Ficção Científica</button>
            <button type="button" class="filtro-btn" data-genero="Suspense">Suspense</button>
            <button type="button" class="filtro-btn" data-genero="Não Ficção">Não Ficção</button>
        </div>

        <div class="bandeja" id="bandeja">
            <p class="mensagem-vazia" id="mensagem-vazia" <?= $livros ? 'hidden' : '' ?>>Nenhum livro encontrado.</p>
            <?php foreach ($livros as $livro): ?>
                <div class="cartao-livro" data-titulo="<?= e($livro['titulo']) ?>" data-genero="<?= e($livro['genero']) ?>">
                    <div class="capa-placeholder">
                        <?php if ($livro['capa'] !== ''): ?>
                            <img src="<?= e($livro['capa']) ?>" alt="Capa do livro">
                        <?php else: ?>
                            Capa do Livro
                        <?php endif; ?>
                    </div>
                    <div class="info-livro">
                        <div class="topo-cartao">
                            <span class="tag-genero"><?= e($livro['genero']) ?></span>
                            <span class="tag-classificacao"><?= e($livro['classificacao']) ?></span>
                        </div>
                        <h2 class="titulo-livro"><?= e($livro['titulo']) ?></h2>
                        <p class="autor-livro"><?= e($livro['autor']) ?></p>
                        <p class="editora-livro">Editora: <?= e($livro['editora']) ?></p>
                        <div class="acoes-cartao">
                            <a class="btn-emprestar" href="registrar_emprestimo.php?id=<?= (int) $livro['id'] ?>">Emprestar livro</a>
                            <a class="btn-editar" href="editar.php?id=<?= (int) $livro['id'] ?>">Editar livro</a>
                            <form method="post" action="excluir.php" onsubmit="return confirm('Excluir este livro do acervo?');">
                                <input type="hidden" name="id" value="<?= (int) $livro['id'] ?>">
                                <button type="submit" class="btn-excluir">Excluir livro</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

    <script src="js/script.js"></script>
    <script>
        const pesquisa = document.getElementById("pesquisa");
        const filtros = configurarFiltros(document.getElementById("filtros"), mostrarLivros);

        function mostrarLivros() {
            aplicarBusca(pesquisa.value.trim(), filtros.generos());
        }

        document.getElementById("btn-buscar").addEventListener("click", mostrarLivros);
        pesquisa.addEventListener("keydown", (evento) => {
            if (evento.key === "Enter") {
                mostrarLivros();
            }
        });
    </script>
</body>

</html>
