<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/telegram.php';

header('Content-Type: application/json; charset=utf-8');

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

if ($path === '/health' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    http_response_code(200);
    echo json_encode(['ok' => true, 'service' => 'cacador-ofertas']);
    exit;
}

if ($path === '/test' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $adminSecret = getenv('ADMIN_SECRET') ?: '';
    $provided = $_SERVER['HTTP_X_ADMIN_SECRET'] ?? '';

    if ($adminSecret === '' || !hash_equals($adminSecret, $provided)) {
        http_response_code(401);
        echo json_encode(['ok' => false, 'error' => 'Não autorizado']);
        exit;
    }

    try {
        telegramSendMessage("🤖 Caçador de Ofertas conectado!\n\nEste é apenas um teste de envio.");
        echo json_encode(['ok' => true, 'message' => 'Mensagem enviada ao grupo.']);
    } catch (Throwable $e) {
        http_response_code(500);
        echo json_encode(['ok' => false, 'error' => 'Falha ao enviar mensagem. Verifique as variáveis do serviço.']);
    }
    exit;
}

http_response_code(404);
echo json_encode(['ok' => false, 'error' => 'Rota não encontrada']);
