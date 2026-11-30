<?php
require 'conexao.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipo = $_POST['tipo'];
    $nome = trim($_POST['nome']);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

    $pdo->beginTransaction();
    $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha, tipo, consentimento_lgpd) VALUES (?, ?, ?, ?, 1)");
    $stmt->execute([$nome, $email, $senha, $tipo]);
    $uid = $pdo->lastInsertId();

    if ($tipo === 'voluntario') {
        $pdo->prepare("INSERT INTO voluntarios (usuario_id, telefone, cidade, habilidade, disponibilidade) VALUES (?, ?, ?, ?, ?)")
            ->execute([$uid, $_POST['telefone'], $_POST['cidade'], $_POST['habilidade'], $_POST['disponibilidade']]);
    } else {
        $pdo->prepare("INSERT INTO organizacoes (usuario_id, cnpj, area_atuacao) VALUES (?, ?, ?)")
            ->execute([$uid, $_POST['cnpj'], $_POST['area_atuacao']]);
    }
    $pdo->commit();
    header("Location: index.php");
    exit;
}
?>
