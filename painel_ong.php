<?php
require 'conexao.php';
// Compartilhar voluntário aprovado com outra ONG parceira
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['compartilhar_voluntario'])) {
    $voluntario_id = (int)$_POST['voluntario_id'];
    $acao_destino_id = (int)$_POST['acao_destino_id'];
    $comp = $pdo->prepare("INSERT INTO inscricoes_compartilhadas (acao_id, voluntario_id, ong_origem_id, status) VALUES (?, ?, ?, 'Compartilhado')");
    $comp->execute([$acao_destino_id, $voluntario_id, $ong['id']]);
}
?>
