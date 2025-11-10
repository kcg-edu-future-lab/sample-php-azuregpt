<?php

function loadEnv($path) {
    if (!file_exists($path)) throw new Exception(".envファイルが見つかりません: $path");
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        list($key, $value) = array_map('trim', explode('=', $line, 2));
        $value = trim($value, "\"'");
        putenv("$key=$value");
    }
}

// 参考: https://goke.work/programing/1278
function call_gpt($messages, $api_url, $api_key) {
    // リクエストヘッダー
    $headers = array(
        "Content-Type: application/json",
        "api-key: " . $api_key
    );

    // リクエストボディ
    $data = array(
        "messages" => $messages,
        "max_tokens" => 800, // 応答の最大トークン数（≒文字数）を設定
        "temperature" => 0.7,
        "frequency_penalty" => 0,
        "presence_penalty" => 0,
        "top_p" => 0.95,
        "stop" => null
    );

    // cURLを初期化
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $api_url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    // APIにリクエストを送信し、応答を取得
    $response = curl_exec($ch);

    // cURLを閉じる
    curl_close($ch);

    return $response;
}

// OpenAI API URL and Key
loadEnv(__DIR__ . '/.env');
$url = getenv("AZURE_URL");
$key = getenv("AZURE_API_KEY");

$messages = array(
    array("role" => "system", "content" => "You are a helpful assistant."),
    array("role" => "user", "content" => "コーヒーの美味しい淹れ方を教えて")
);

$response = call_gpt($messages, $url, $key);
$response_decoded = json_decode($response, true);

if(array_key_exists("error", $response_decoded)){
    echo "Error<br/>\n";
    var_dump($response_decoded);
} else{
    // 応答を表示
    echo "Prompt: " . $messages[1]["content"] . "\n";
    echo "Response: " . $response_decoded["choices"][0]["message"]["content"] . "\n";
}
?>
