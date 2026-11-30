<?php
require 'conexao.php';
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $senha = $_POST['senha'] ?? '';
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();

    if ($usuario && password_verify($senha, $usuario['senha'])) {
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['nome'] = $usuario['nome'];
        $_SESSION['tipo'] = $usuario['tipo'];
        header("Location: " . ($usuario['tipo'] === 'ong' ? 'painel_ong.php' : 'painel_voluntario.php'));
        exit;
    } else {
        $erro = "E-mail ou senha inválidos.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ConectaSocial | Captação e Compartilhamento de Voluntários</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">ConectaSocial</a>
            <a href="cadastro.php" class="btn btn-outline-light btn-sm">Criar Conta</a>
        </div>
    </nav>
    <div class="container py-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <h1 class="display-6 fw-bold">Conectando talentos solidários às ONGs.</h1>
                <p class="lead text-muted">Cadastre suas habilidades uma única vez e seja compartilhado com ações sociais compatíveis.</p>
                <a href="cadastro.php?tipo=voluntario" class="btn btn-primary">Quero ser Voluntário</a>
                <a href="cadastro.php?tipo=ong" class="btn btn-outline-secondary">Sou uma ONG</a>
            </div>
            <div class="col-lg-5">
                <div class="card shadow-sm p-4">
                    <h5 class="fw-bold mb-3">Acesso à Plataforma</h5>
                    <?php if ($erro): ?><div class="alert alert-danger py-1"><?= htmlspecialchars($erro) ?></div><?php endif; ?>
                    <form method="POST">
                        <input type="email" name="email" class="form-control mb-2" required placeholder="E-mail">
                        <input type="password" name="senha" class="form-control mb-3" required placeholder="Senha">
                        <button type="submit" class="btn btn-primary w-100">Entrar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
