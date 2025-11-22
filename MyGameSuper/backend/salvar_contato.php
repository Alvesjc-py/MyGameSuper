<?php
/**
 * salvar_contato.php - Recebe dados JSON do formulário de contato e insere no BD.
 * Método: POST (JSON) -> { nome, email, telefone, mensagem }
 */
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *'); // opcional para teste
require_once __DIR__ . '/conexao.php';

$pdo = getPDO();

// Lê corpo bruto
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(['sucesso' => false, 'mensagem' => 'JSON inválido']);
    exit;
}

// Sanitização e validação simples
$nome = trim($data['nome'] ?? '');
$email = trim($data['email'] ?? '');
$telefone = trim($data['telefone'] ?? '');
$mensagem = trim($data['mensagem'] ?? '');

if ($nome === '' || $email === '' || $mensagem === '') {
    http_response_code(422);
    echo json_encode(['sucesso' => false, 'mensagem' => 'Campos obrigatórios faltando']);
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    echo json_encode(['sucesso' => false, 'mensagem' => 'Email inválido']);
    exit;
}

try {
    $stmt = $pdo->prepare('INSERT INTO contato (nome, email, telefone, mensagem, criado_em) VALUES (?,?,?,?, NOW())');
    $stmt->execute([$nome, $email, $telefone, $mensagem]);
    echo json_encode(['sucesso' => true]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro interno', 'detalhe' => $e->getMessage()]);
}
