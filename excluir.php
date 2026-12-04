<?php

require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: listar.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);

$stmt = $conexao->prepare('DELETE FROM emprestimos WHERE livro_id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$stmt->close();

$stmt = $conexao->prepare('DELETE FROM livros WHERE id = ? AND emprestado = 0');
$stmt->bind_param('i', $id);
$stmt->execute();
$apagou = $stmt->affected_rows > 0;
$stmt->close();

flash($apagou ? 'Livro excluído.' : 'Não foi possível excluir este livro.', $apagou ? 'ok' : 'erro');
header('Location: listar.php');
exit;
