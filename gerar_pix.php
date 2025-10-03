<?php

header('Content-Type: application/json');

if (isset($_POST['valor'])) {
    $valorReais = floatval($_POST['valor']);

    if ($valorReais < 0.50) {
        echo json_encode(["status" => "erro", "mensagem" => "Valor mínimo é R$0,50."]);
        exit;
    }

    $valorCentavos = intval($valorReais * 100);

    $apiUrl = 'https://api.syncpayments.com.br/api/pix/cashIn';
    $token = '116b9d31-e341-4a81-bd36-f0c2133e4e80';

    $data = [
        "value" => $valorCentavos
    ];

    $ch = curl_init($apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer $token",
        "Accept: application/json",
        "Content-Type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode === 200) {
        $resposta = json_decode($response, true);
        if (isset($resposta['qr_code']) && isset($resposta['qr_code_base64'])) {
            echo json_encode([
                "status" => "ok",
                "qrcode" => $resposta['qr_code'],
                "qrcode_base64" => $resposta['qr_code_base64']
            ]);
        } else {
            echo json_encode(["status" => "erro", "mensagem" => "Erro inesperado na resposta da API."]);
        }
    } else {
        echo json_encode(["status" => "erro", "mensagem" => "Erro ao gerar o PIX. Código: $httpCode"]);
    }
} else {
    echo json_encode(["status" => "erro", "mensagem" => "Parâmetro inválido."]);
}
