<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/telegram.php';

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($path === '/health' && $method === 'GET') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => true, 'service' => 'cacador-ofertas']);
    exit;
}
if ($path === '/test' && $method === 'GET') {
    header('Content-Type: text/html; charset=utf-8');
    echo '<!doctype html><html lang="pt-br"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Teste Telegram</title><body style="font:16px Arial;max-width:420px;margin:40px auto;padding:16px"><h2>Testar Caçador de Ofertas</h2><p>Digite a senha ADMIN_SECRET configurada no Render.</p><form method="post" action="/test"><input type="password" name="admin_secret" placeholder="Senha administrativa" required style="width:100%;padding:12px;box-sizing:border-box"><button style="margin-top:12px;padding:12px 18px">Enviar mensagem de teste</button></form></body></html>';
    exit;
}
if ($path === '/test' && $method === 'POST') {
    $secret = getenv('ADMIN_SECRET') ?: '';
    $provided = $_POST['admin_secret'] ?? '';
    if ($secret === '' || !is_string($provided) || !hash_equals($secret, $provided)) {
        http_response_code(401);
        echo 'Senha incorreta ou ADMIN_SECRET não configurada.';
        exit;
    }
    try {
        telegramSendMessage("🤖 Caçador de Ofertas conectado!\n\nEste é apenas um teste de envio.");
        echo 'Sucesso! Confira o grupo Caçador de Ofertas no Telegram.';
    } catch (Throwable $e) {
        http_response_code(500);
        echo 'Falha ao enviar. Confira TELEGRAM_BOT_TOKEN e TELEGRAM_CHAT_ID no Render.';
    }
    exit;
}
http_response_code(404);
header('Content-Type: application/json; charset=utf-8');
echo json_encode(['ok' => false, 'error' => 'Rota não encontrada']);
