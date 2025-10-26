<?php
/**
 * Simple Test
 */

// Test API call
$ocb = '0a444263-3b98-4e5b-a713-bdf56ebde42e';
$segment = '1422';
$host = 'https://aff-api-a.bpsgameserver.com';

$url = sprintf('%s/isa/v2/%s/el/event?ocb=%s&categoryIds=1&eventPhase=1', $host, $segment, $ocb);

echo "Testing: $url\n\n";

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 20);
$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);

if (!empty($data['el'])) {
    echo "✅ Found " . count($data['el']) . " events!\n\n";
    
    $event = $data['el'][0];
    echo "First match: " . ($event['en'] ?? 'Unknown') . "\n";
    echo "Time: " . ($event['sd'] ?? '') . "\n";
    
    foreach ($event['ml'] ?? [] as $market) {
        if (in_array($market['mti'] ?? '', ['MW3W','1X2'])) {
            echo "Odds: ";
            foreach ($market['msl'] as $sel) {
                echo $sel['mst'] . "=" . $sel['msp'] . " ";
            }
            echo "\n";
            break;
        }
    }
} else {
    echo "❌ No events found\n";
    echo "Response: " . substr($response, 0, 500) . "\n";
}
?>

