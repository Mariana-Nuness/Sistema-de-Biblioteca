<?php

require_once __DIR__ . '/includes/conexao.php';

header('Location: ' . (empty($_SESSION['admin_id']) ? 'login.php' : 'listar.php'));
exit;
