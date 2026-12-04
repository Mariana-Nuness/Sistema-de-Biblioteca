<?php

require_once __DIR__ . '/includes/auth.php';

$rotulosGenero = rotulosGenero();
$rotulosClassificacao = rotulosClassificacao();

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
        || !$arquivo || ($arquivo['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE
    ) {
        flash('Preencha todos os campos para cadastrar o livro.', 'erro');
        header('Location: cadastro.php');
        exit;
    }

    $upload = salvarUploadCapa($arquivo, __DIR__);
    if (isset($upload['erro'])) {
        flash($upload['erro'], 'erro');
        header('Location: cadastro.php');
        exit;
    }

    $capa = $upload['caminho'];
    $generoTexto = $rotulosGenero[$genero];
    $classificacaoTexto = $rotulosClassificacao[$classificacao];
    $emprestado = 0;

    $stmt = $conexao->prepare(
        'INSERT INTO livros (titulo, autor, genero, classificacao, editora, capa, emprestado) VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->bind_param('ssssssi', $titulo, $autor, $generoTexto, $classificacaoTexto, $editora, $capa, $emprestado);
    $stmt->execute();
    $stmt->close();

    flash('O livro foi cadastrado com sucesso.');
    header('Location: listar.php');
    exit;
}

$paginaAtual = 'cadastro';
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Biblioteca - Cadastrar Livros</title>
  <link rel="stylesheet" href="css/estilo.css">
</head>

<body>
  <?php require __DIR__ . '/includes/menu.php'; ?>

  <main class="main-formulario">
    <h1 class="titulo-secao">Cadastrar Livro</h1>
    <?php require __DIR__ . '/includes/aviso.php'; ?>

    <form class="cartao-formulario" id="form-cadastro" method="post" action="cadastro.php" enctype="multipart/form-data">
      <div class="campo">
        <label for="capa">Imagem da Capa</label>
        <input type="file" id="capa" name="capa" accept="image/*" required>
      </div>

      <div class="campo">
        <label for="titulo">Título do Livro</label>
        <input type="text" id="titulo" name="titulo" maxlength="100" placeholder="Digite o título do livro" required>
      </div>

      <div class="campo">
        <label for="autor">Nome do Autor</label>
        <input type="text" id="autor" name="autor" maxlength="150" placeholder="Digite o nome do autor" required>
      </div>

      <div class="campo">
        <label for="editora">Editora</label>
        <input type="text" id="editora" name="editora" maxlength="50" placeholder="Digite o nome da editora" required>
      </div>

      <div class="linha-dupla">
        <div class="campo">
          <label for="genero">Gênero</label>
          <select id="genero" name="genero" required>
            <option value="" disabled selected>Selecione um gênero</option>
            <?php foreach ($rotulosGenero as $valor => $rotulo): ?>
              <option value="<?= e($valor) ?>"><?= e($rotulo) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="campo">
          <label for="classificacao">Classificação Indicativa</label>
          <select id="classificacao" name="classificacao" required>
            <option value="" disabled selected>Selecione a classificação</option>
            <?php foreach ($rotulosClassificacao as $valor => $rotulo): ?>
              <option value="<?= e($valor) ?>"><?= e($valor === 'livre' ? 'Livre (L)' : $rotulo) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <button type="submit" class="btn-salvar">Cadastrar Livro</button>
    </form>
  </main>

  <script src="js/script.js"></script>
</body>

</html>
