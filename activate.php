<?php
/**
 * Quick Activation - Set default settings
 */
require_once('../../../wp-load.php');

$settings = [
    'ocb' => '0a444263-3b98-4e5b-a713-bdf56ebde42e',
    'segment' => '1422',
    'api_host' => 'https://aff-api-a.bpsgameserver.com',
    'debug' => 1
];

update_option('betsson_settings', $settings);

echo "✅ Plugin activated!\n\n";
echo "Settings saved:\n";
echo "- OCB: " . $settings['ocb'] . "\n";
echo "- Segment: " . $settings['segment'] . "\n";
echo "- API Host: " . $settings['api_host'] . "\n\n";
echo "Now use shortcode: [betsson_odds_table]\n";
?>

