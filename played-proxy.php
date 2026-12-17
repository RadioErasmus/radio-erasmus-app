<?php
// Same-origin proxy for the Radio Erasmus played-history page.
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
$url = 'http://caster04.streampakket.com:8636/played.html?sid=1';
$body = false;
if (function_exists('curl_init')) {
  $ch = curl_init($url);
  curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_CONNECTTIMEOUT => 8, CURLOPT_TIMEOUT => 15, CURLOPT_USERAGENT => 'RadioErasmusApp/1.0']);
  $body = curl_exec($ch);
  $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
  curl_close($ch);
  if ($body === false || $status < 200 || $status >= 300) $body = false;
}
if ($body === false && ini_get('allow_url_fopen')) { $context = stream_context_create(['http' => ['timeout' => 15, 'header' => "User-Agent: RadioErasmusApp/1.0\r\n"]]); $body = @file_get_contents($url, false, $context); }
if ($body === false) { http_response_code(502); echo '<p>De afspeelgeschiedenis is tijdelijk niet bereikbaar.</p>'; exit; }
echo $body;
?>
