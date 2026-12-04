<?php

require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'devolver') {
    $id = (int) ($_POST['id'] ?? 0);

    $conexao->begin_transaction();
    $stmt = $conexao->prepare('DELETE FROM emprestimos WHERE livro_id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();

    $stmt = $conexao->prepare('UPDATE livros SET emprestado = 0 WHERE id = ? AND emprestado = 1');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $devolveu = $stmt->affected_rows > 0;
    $stmt->close();
    $conexao->commit();

    flash($devolveu ? 'Livro marcado como entregue.' : 'Este empréstimo não foi encontrado.', $devolveu ? 'ok' : 'erro');
    header('Location: emprestimos.php');
    exit;
}

$sql = 'SELECT l.id, l.titulo, l.autor, l.genero, l.capa,
               e.nome_mutuario, e.telefone, e.cpf, e.data_retirada, e.data_devolucao
        FROM livros l
        INNER JOIN emprestimos e ON e.id = (
            SELECT MAX(id) FROM emprestimos WHERE livro_id = l.id
        )
        WHERE l.emprestado = 1
        ORDER BY e.data_devolucao';
$emprestimos = $conexao->query($sql)->fetch_all(MYSQLI_ASSOC);
$hoje = new DateTime('today');
$paginaAtual = 'emprestimos';
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Biblioteca - Empréstimos</title>
  <link rel="stylesheet" href="css/estilo.css">
</head>

<body>
  <?php require __DIR__ . '/includes/menu.php'; ?>

  <main>
    <h1 class="titulo-secao">Empréstimos</h1>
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

    <div class="bandeja bandeja-emprestimos" id="bandeja">
      <p class="mensagem-vazia" id="mensagem-vazia" <?= $emprestimos ? 'hidden' : '' ?>>Nenhum empréstimo encontrado.</p>
      <?php foreach ($emprestimos as $livro): ?>
        <?php
          $devolucao = new DateTime($livro['data_devolucao']);
          $atrasado = $hoje > $devolucao;
        ?>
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
              <span class="status <?= $atrasado ? 'pendente' : 'ativo' ?>"><?= $atrasado ? 'Atrasado' : 'No prazo' ?></span>
            </div>
            <h2 class="titulo-livro"><?= e($livro['titulo']) ?></h2>
            <p class="autor-livro"><?= e($livro['autor']) ?></p>
            <div class="detalhes-emprestimo">
              <div class="bloco-dados">
                <span><strong>Mutuário:</strong> <?= e($livro['nome_mutuario']) ?></span>
                <span><strong>Telefone:</strong> <?= e($livro['telefone']) ?></span>
                <span><strong>CPF:</strong> <?= e($livro['cpf']) ?></span>
              </div>
              <span>Retirada: <strong><?= e(formatarData($livro['data_retirada'])) ?></strong></span>
              <span>Devolução: <strong><?= e(formatarData($livro['data_devolucao'])) ?></strong></span>
            </div>
            <form method="post" action="emprestimos.php" onsubmit="return confirm('Confirma que este livro foi entregue?');">
              <input type="hidden" name="acao" value="devolver">
              <input type="hidden" name="id" value="<?= (int) $livro['id'] ?>">
              <button type="submit" class="btn-entregue">Livro entregue</button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </main>

  <script src="js/script.js"></script>
  <script>
    const pesquisa = document.getElementById("pesquisa");
    const filtros = configurarFiltros(document.getElementById("filtros"), mostrarEmprestimos);

    function mostrarEmprestimos() {
      aplicarBusca(pesquisa.value.trim(), filtros.generos());
    }

    document.getElementById("btn-buscar").addEventListener("click", mostrarEmprestimos);
    pesquisa.addEventListener("keydown", (evento) => {
      if (evento.key === "Enter") {
        mostrarEmprestimos();
      }
    });
  </script>
</body>

</html>
