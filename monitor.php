<?php
$token = getenv('TELEGRAM_BOT_TOKEN');
$chatId = getenv('TELEGRAM_CHAT_ID');
$serp = getenv('SERPAPI_KEY');

if (!$token || !$chatId || !$serp) {
    exit("Faltam segredos.\n");
}

$file = __DIR__ . '/sent_ids.json';
$sent = file_exists($file)
    ? json_decode(file_get_contents($file), true) ?? []
    : [];

$products = [
    ['name' => 'Fita LED RGB 5050', 'query' => 'fita led rgb 5050 kit 5m controle', 'max' => 30],
    ['name' => 'Prateleira preta 120 cm', 'query' => 'prateleira preta 120 cm', 'max' => 55],
];

foreach ($products as $product) {
    $url = 'https://serpapi.com/search.json?' . http_build_query([
        'engine' => 'google_shopping',
        'q' => $product['query'],
        'gl' => 'br',
        'hl' => 'pt-br',
        'google_domain' => 'google.com.br',
        'api_key' => $serp,
    ]);

    $ch = curl_init($url);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 90]);
    $response = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $data = json_decode($response ?: '', true) ?? [];
    $results = $data['shopping_results'] ?? [];
    echo "{$product['name']}: HTTP $code, " . count($results) . " resultados\n";
    if (isset($data['error'])) echo "Erro: {$data['error']}\n";

    $prices = array_map(fn($i) => (float)($i['extracted_price'] ?? 0), $results);
    sort($prices);
    echo "Menores preços: " . implode(', ', array_slice($prices, 0, 5)) . "\n";

    foreach ($results as $item) {
        $title = $item['title'] ?? '';
        $price = (float)($item['extracted_price'] ?? 0);
        $link = $item['link'] ?? $item['product_link'] ?? '';
        $store = $item['source'] ?? 'loja não informada';
        $id = md5($store . $title . $price);

        if (!$link || isset($sent[$id])) continue;
        if ($price <= 0 || $price > $product['max']) continue;

        echo "- {$title} | R$ {$price}\n";

        $n = mb_strtolower($title);
        $aviso = '';
        if ($product['name'] === 'Fita LED RGB 5050') {
            if (!str_contains($n, 'led')) continue;
        } else {
            if (!str_contains($n, 'prateleira')) continue;
            if (!preg_match('/pret[oa]|black/', $n)) continue;
            if (preg_match('/120|1[,.]2/', $n)) {
                $aviso = "📏 Tamanho 120 cm aparece no título\n";
            } else {
                $aviso = "⚠️ O tamanho NÃO aparece no título. Confirme se é 120 cm no anúncio\n";
            }
        }

        $msg = "🔥 <b>OFERTA ENCONTRADA!</b>\n\n";
        $msg .= "<b>{$product['name']}</b>\n" . htmlspecialchars($title) . "\n";
        $msg .= "💰 <b>R$ " . number_format($price, 2, ',', '.') . "</b>\n";
        $msg .= "🏪 " . htmlspecialchars($store) . "\n";
        $msg .= $aviso;
        $msg .= "📍 Confira frete e entrega para o CEP 42850-000\n\n";
        $msg .= "<a href=\"" . htmlspecialchars($link) . "\">VER OFERTA</a>\n\n";
        $msg .= "Confira os detalhes antes de comprar.";

        $ch = curl_init("https://api.telegram.org/bot{$token}/sendMessage");
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => [
                'chat_id' => $chatId,
                'text' => $msg,
                'parse_mode' => 'HTML',
            ],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 20,
        ]);
        $result = json_decode(curl_exec($ch), true);
        curl_close($ch);

        if ($result['ok'] ?? false) {
            $sent[$id] = true;
            file_put_contents($file, json_encode($sent, JSON_PRETTY_PRINT));
        }
    }
}

echo "Busca finalizada.\n";
