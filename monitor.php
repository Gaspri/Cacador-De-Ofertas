
<?php

$token = getenv('TELEGRAM_BOT_TOKEN');
$chatId = getenv('TELEGRAM_CHAT_ID');

if (!$token || !$chatId) {
    exit("Configure TELEGRAM_BOT_TOKEN e TELEGRAM_CHAT_ID.\n");
}

$file = __DIR__ . '/sent_ids.json';
$sent = file_exists($file)
    ? json_decode(file_get_contents($file), true) ?? []
    : [];

$products = [
    [
        'name' => 'Fita LED RGB 5050',
        'query' => 'fita led rgb 5050 kit 5m',
        'max' => 30
    ],
    [
        'name' => 'Prateleira preta 120 cm',
        'query' => 'prateleira preta 120 cm',
        'max' => 50
    ]
];

foreach ($products as $product) {
    $url = 'https://api.mercadolibre.com/sites/MLB/search?q='
        . urlencode($product['query'])
        . '&sort=price_asc&limit=50';

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 20,
        CURLOPT_USERAGENT => 'CacadorDeOfertas/1.0'
    ]);

    $response = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
echo "{$product['name']}: HTTP $code\n";
    curl_close($ch);

    if (!$response) continue;

    $data = json_decode($response, true);

    foreach (($data['results'] ?? []) as $item) {
        $id = $item['id'] ?? '';
        $title = $item['title'] ?? '';
        $price = (float)($item['price'] ?? 0);
        $link = $item['permalink'] ?? '';
        $free = $item['shipping']['free_shipping'] ?? false;

        if (!$id || isset($sent[$id]) || !$link || !$free) continue;
        if ($price <= 0 || $price > $product['max']) continue;

        $normalized = mb_strtolower($title);

        if ($product['name'] === 'Fita LED RGB 5050') {
            if (
                !str_contains($normalized, 'rgb') ||
                !str_contains($normalized, '5050')
            ) continue;
        } else {
            if (
                !str_contains($normalized, '120') ||
                !str_contains($normalized, 'pret')
            ) continue;
        }

        $message = "🔥 <b>OFERTA ENCONTRADA!</b>\n\n";
        $message .= "<b>{$product['name']}</b>\n";
        $message .= htmlspecialchars($title) . "\n";
        $message .= "💰 <b>R$ " . number_format($price, 2, ',', '.') . "</b>\n";
        $message .= "🚚 Frete grátis indicado pelo anúncio\n";
        $message .= "📍 Confira a entrega para o CEP 42850-000\n\n";
        $message .= "<a href=\"{$link}\">VER OFERTA</a>\n\n";
        $message .= "Confira os detalhes antes de comprar.";

        $api = "https://api.telegram.org/bot{$token}/sendMessage";

        $ch = curl_init($api);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => [
                'chat_id' => $chatId,
                'text' => $message,
                'parse_mode' => 'HTML',
                'disable_web_page_preview' => false
            ],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 20
        ]);

        $result = curl_exec($ch);
        curl_close($ch);

        $resultData = json_decode($result, true);

        if ($resultData['ok'] ?? false) {
            $sent[$id] = true;
            file_put_contents(
                $file,
                json_encode($sent, JSON_PRETTY_PRINT)
            );
        }
    }
}

echo "Busca finalizada.\n";
