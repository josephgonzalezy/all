<?php
$botToken = "PUT_YOUR_BOT_TOKEN_HERE";
$chatId = "PUT_YOUR_CHAT_ID_HERE";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

$fields = [
    "name" => "Name",
    "email" => "E-Mail",
    "phone" => "Telefon",
    "country" => "Land/Kanton",
    "city" => "Stadt",
    "investment" => "Investitionssumme",
    "custom_amount" => "Wunschbetrag",
    "message" => "Nachricht"
];

$messageLines = ["Neue Investitionsanfrage:"];

foreach ($fields as $key => $label) {
    $value = isset($_POST[$key]) ? trim($_POST[$key]) : "";
    if ($value !== "") {
        $safeValue = htmlspecialchars($value, ENT_QUOTES, "UTF-8");
        $messageLines[] = "$label: $safeValue";
    }
}

$consent = isset($_POST["consent"]) ? "Ja" : "Nein";
$messageLines[] = "Einverständnis: $consent";

$payload = [
    "chat_id" => $chatId,
    "text" => implode("\n", $messageLines)
];

$telegramUrl = "https://api.telegram.org/bot{$botToken}/sendMessage";

$ch = curl_init($telegramUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
$response = curl_exec($ch);
$error = curl_errno($ch);
curl_close($ch);

if ($error) {
    header("Location: index.html?status=error");
    exit;
}

header("Location: index.html?status=success");
exit;
