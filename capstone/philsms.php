<?php
function sendSMS($recipient, $message) {
    $url = "https://dashboard.philsms.com/api/v3/sms/send";
    $apiKey = "81|dLhVxHfXMFlYlfpofWvPjeKoXYiI3g6OnsP9dhNEbaa33ce3";

    // Convert to international format kung nagsimula sa 0
    if (substr($recipient, 0, 1) == "0") {
        $recipient = "63" . substr($recipient, 1);
    }

    $data = [
        "recipient" => $recipient,
        "sender_id" => "PhilSMS",
        "message"   => $message,
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer " . $apiKey,
        "Content-Type: application/json",
        "Accept: application/json"
    ]);

    $response = curl_exec($ch);
    curl_close($ch);

    return json_decode($response, true);
}
?>
