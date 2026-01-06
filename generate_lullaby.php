<?php
$text = $_GET['text'] ?? 'Good night baby';

$apiKey = "PASTE_YOUR_GOOGLE_TTS_API_KEY_HERE";

$url = "https://texttospeech.googleapis.com/v1/text:synthesize?key=".$apiKey;

$data = [
  "input" => ["text" => $text],
  "voice" => [
    "languageCode" => "hi-IN",
    "name" => "hi-IN-Wavenet-A"
  ],
  "audioConfig" => [
    "audioEncoding" => "MP3",
    "speakingRate" => 0.85,
    "pitch" => -2
  ]
];

$options = [
  "http" => [
    "header" => "Content-Type: application/json",
    "method" => "POST",
    "content" => json_encode($data)
  ]
];

$response = file_get_contents($url, false, stream_context_create($options));
$result = json_decode($response, true);

header("Content-Type: audio/mpeg");
echo base64_decode($result["audioContent"]);
