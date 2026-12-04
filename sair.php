<?php

require_once __DIR__ . '/includes/conexao.php';

$_SESSION = [];
session_destroy();

header('Location: login.php');
exit;
