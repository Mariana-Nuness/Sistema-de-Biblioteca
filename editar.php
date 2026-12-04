<?php

require_once __DIR__ . '/includes/auth.php';

$rotulosGenero = rotulosGenero();
$rotulosClassificacao = rotulosClassificacao();

$id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
$stmt = $conexao->prepare('SELECT id, titulo, autor, genero, classificacao, editora, capa FROM livros WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$livro = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$livro) {
    flash('Livro não encontrado.', 'erro');
    header('Location: listar.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $autor = trim($_POST['autor'] ?? '');
    $editora = trim($_POST['editora'] ?? '');
    $genero = $_POST['genero'] ?? '';
    $classificacao = $_POST['classificacao'] ?? '';
    $arquivo = $_FILES['capa'] ?? null;

    if (
        $titulo === '' || $autor === '' || $editora === ''
        || !isset($rotulosGenero[$genero])
        || !isset($rotulosClassificacao[$classificacao])
    ) {
        flash('Preencha todos os campos obrigatórios.', 'erro');
        header('Location: editar.php?id=' . $id);
        exit;
    }

    $capa = $livro['capa'];
    if ($arquivo && ($arquivo['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        $upload = salvarUploadCapa($arquivo, __DIR__);
        if (isset($upload['erro'])) {
            flash($upload['erro'], 'erro');
            header('Location: editar.php?id=' . $id);
            exit;
        }
        $capa = $upload['caminho'];
    }

    $generoTexto = $rotulosGenero[$genero];
    $classificacaoTexto = $rotulosClassificacao[$classificacao];

    $stmt = $conexao->prepare(
        'UPDATE livros SET titulo = ?, autor = ?, genero = ?, classificacao = ?, editora = ?, capa = ? WHERE id = ?'
    );
    $stmt->bind_param('ssssssi', $titulo, $autor, $generoTexto, $classificacaoTexto, $editora, $capa, $id);
    $stmt->execute();
    $stmt->close();

    flash('Livro atualizado com sucesso.');
    header('Location: listar.php');
    exit;
}

$paginaAtual = '';
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Biblioteca - Editar Livro</title>
  <link rel="stylesheet" href="css/estilo.css">
</head>

<body>
  <?php require __DIR__ . '/includes/menu.php'; ?>

  <main class="main-formulario">
    <a href="listar.php" class="voltar">&larr; Voltar para a Tela Principal</a>
    <h1 class="titulo-secao">Editar Livro</h1>
    <?php require __DIR__ . '/includes/aviso.php'; ?>

    <form class="cartao-formulario" id="form-editar" method="post" action="editar.php" enctype="multipart/form-data">
      <input type="hidden" name="id" value="<?= (int) $livro['id'] ?>">

      <div class="campo">
        <label for="capa">Imagem da Capa (opcional para manter a atual)</label>
        <?php if ($livro['capa'] !== ''): ?>
          <div class="capa-atual">
            <img src="<?= e($livro['capa']) ?>" alt="Capa atual do livro">
            <span>Capa atual cadastrada</span>
          </div>
        <?php endif; ?>
        <input type="file" id="capa" name="capa" accept="image/*">
      </div>

      <div class="campo">
        <label for="titulo">Título do Livro</label>
        <input type="text" id="titulo" name="titulo" maxlength="100" value="<?= e($livro['titulo']) ?>" required>
      </div>

      <div class="campo">
        <label for="autor">Nome do Autor</label>
        <input type="text" id="autor" name="autor" maxlength="150" value="<?= e($livro['autor']) ?>" required>
      </div>

      <div class="campo">
        <label for="editora">Editora</label>
        <input type="text" id="editora" name="editora" maxlength="50" value="<?= e($livro['editora']) ?>" required>
      </div>

      <div class="linha-dupla">
        <div class="campo">
          <label for="genero">Gênero</label>
          <select id="genero" name="genero" required>
            <?php foreach ($rotulosGenero as $valor => $rotulo): ?>
              <option value="<?= e($valor) ?>"<?= $rotulo === $livro['genero'] ? ' selected' : '' ?>><?= e($rotulo) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="campo">
          <label for="classificacao">Classificação Indicativa</label>
          <select id="classificacao" name="classificacao" required>
            <?php foreach ($rotulosClassificacao as $valor => $rotulo): ?>
              <option value="<?= e($valor) ?>"<?= $rotulo === $livro['classificacao'] ? ' selected' : '' ?>><?= e($valor === 'livre' ? 'Livre (L)' : $rotulo) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <button type="submit" class="btn-salvar">Salvar Alterações</button>
    </form>
  </main>

  <script src="js/script.js"></script>
</body>

</html>
