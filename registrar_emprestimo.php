<?php

require_once __DIR__ . '/includes/auth.php';

$id = (int) ($_POST['livro_id'] ?? $_GET['id'] ?? 0);
$stmt = $conexao->prepare('SELECT id, titulo, autor, editora, emprestado FROM livros WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$livro = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $cpf = trim($_POST['cpf'] ?? '');
    $retirada = $_POST['retirada'] ?? '';
    $devolucao = $_POST['devolucao'] ?? '';

    if (!$livro || (int) $livro['emprestado'] === 1) {
        flash('Selecione um livro disponível na tela principal.', 'erro');
        header('Location: listar.php');
        exit;
    }

    $dataRetirada = DateTime::createFromFormat('Y-m-d', $retirada);
    $dataDevolucao = DateTime::createFromFormat('Y-m-d', $devolucao);
    $datasValidas = $dataRetirada && $dataDevolucao
        && $dataRetirada->format('Y-m-d') === $retirada
        && $dataDevolucao->format('Y-m-d') === $devolucao;

    if ($nome === '' || $telefone === '' || $cpf === '' || !$datasValidas) {
        flash('Os campos precisam estar preenchidos.', 'erro');
        header('Location: registrar_emprestimo.php?id=' . $id);
        exit;
    }

    if ($dataDevolucao < $dataRetirada) {
        flash('A data de devolução não pode ser anterior à retirada.', 'erro');
        header('Location: registrar_emprestimo.php?id=' . $id);
        exit;
    }

    $conexao->begin_transaction();

    $stmt = $conexao->prepare('UPDATE livros SET emprestado = 1 WHERE id = ? AND emprestado = 0');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $reservou = $stmt->affected_rows > 0;
    $stmt->close();

    if ($reservou) {
        $stmt = $conexao->prepare(
            'INSERT INTO emprestimos (livro_id, nome_mutuario, telefone, cpf, data_retirada, data_devolucao) VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->bind_param('isssss', $id, $nome, $telefone, $cpf, $retirada, $devolucao);
        $stmt->execute();
        $stmt->close();
        $conexao->commit();
        flash('Os dados foram salvos.');
        header('Location: emprestimos.php');
        exit;
    }

    $conexao->rollback();
    flash('Este livro já foi emprestado.', 'erro');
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
  <title>Biblioteca - Registrar Empréstimo</title>
  <link rel="stylesheet" href="css/estilo.css">
</head>

<body>
  <?php require __DIR__ . '/includes/menu.php'; ?>

  <main class="main-registro">
    <a href="listar.php" class="voltar">&larr; Voltar para a Tela Principal</a>
    <h1 class="titulo-secao">Registrar Empréstimo</h1>
    <?php require __DIR__ . '/includes/aviso.php'; ?>

    <form class="cartao-registro" id="form-emprestimo" method="post" action="registrar_emprestimo.php">
      <div class="resumo-livro">
        <span style="font-size: 13px; font-weight: bold; color: #4a6A4A; text-transform: uppercase;">Livro Selecionado</span>
        <?php if ($livro && (int) $livro['emprestado'] === 0): ?>
          <h3 id="livro-titulo"><?= e($livro['titulo']) ?></h3>
          <p id="livro-detalhes">Autor: <?= e($livro['autor']) ?> &bull; Editora: <?= e($livro['editora']) ?></p>
          <input type="hidden" name="livro_id" value="<?= (int) $livro['id'] ?>">
        <?php else: ?>
          <h3 id="livro-titulo">Nenhum livro selecionado</h3>
          <p id="livro-detalhes">Autor: — &bull; Editora: —</p>
        <?php endif; ?>
      </div>

      <div class="campo">
        <label for="nome">Nome Completo do Mutuário</label>
        <input type="text" id="nome" name="nome" maxlength="100" placeholder="Digite o nome completo" required>
      </div>

      <div class="campo">
        <label for="telefone">Telefone / WhatsApp</label>
        <input type="text" id="telefone" name="telefone" maxlength="20" placeholder="(00) 00000-0000" required>
      </div>

      <div class="campo">
        <label for="cpf">CPF</label>
        <input type="text" id="cpf" name="cpf" maxlength="20" placeholder="000.000.000-00" required>
      </div>

      <div class="linha-dupla">
        <div class="campo">
          <label for="retirada">Data de Retirada</label>
          <input type="date" id="retirada" name="retirada" required>
        </div>

        <div class="campo">
          <label for="devolucao">Data de Devolução</label>
          <input type="date" id="devolucao" name="devolucao" required>
        </div>
      </div>

      <button type="submit" class="btn-salvar">Salvar Empréstimo</button>
    </form>
  </main>

  <script src="js/script.js"></script>
</body>

</html>
