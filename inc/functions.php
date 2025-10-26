<?php
if( ! function_exists( 'get_plugin_data' ) ) {
	require_once( ABSPATH . 'wp-admin/includes/plugin.php' );
}

/**
 * Gets the site's base URL
 * 
 * @uses get_bloginfo()
 * 
 * @return string $url the site URL
 */
if( ! function_exists( 'bot_site_url' ) ) :
function bot_site_url() {
	$url = get_bloginfo( 'url' );

	return $url;
}
endif;

add_action('rest_api_init', function () {
    register_rest_route('betsson/v1', '/events', [
        'methods'  => 'GET',
        'callback' => 'get_betsson_events',
    ]);
});

function get_betsson_events() {
    $segment = '1422';
    $ocb     = '0a444263-3b98-4e5b-a713-bdf56ebde42e';
    $host    = 'https://aff-api-a.bpsgameserver.com';

    $url = sprintf(
        '%s/isa/v2/%s/el/event?ocb=%s&categoryIds=1&eventPhase=1',
        rtrim($host, '/'),
        $segment,
        $ocb
    );

    $response = wp_remote_get($url, ['timeout' => 20]);
    if (is_wp_error($response)) {
        return ['error' => $response->get_error_message()];
    }

    $data = json_decode(wp_remote_retrieve_body($response), true);
    if (empty($data['el'])) {
        return ['message' => 'No events found'];
    }

    return $data;

    $events = [];
    foreach ($data['el'] as $event) {
        $match_name = $event['en'] ?? 'Unknown Match';
        $match_time = isset($event['sd']) ? date('Y-m-d H:i', strtotime($event['sd'])) : '';

        // Find the Match Winner (1X2) market
        $markets = $event['ml'] ?? [];
        foreach ($markets as $market) {
            if (
                isset($market['mti']) &&
                in_array($market['mti'], ['MW3W', 'MW2W', '1X2'])
            ) {
                $odds = [];
                foreach ($market['msl'] as $sel) {
                    $odds[$sel['mst']] = $sel['msp'];
                }

                $events[] = [
                    'match' => $match_name,
                    'time'  => $match_time,
                    'odds'  => [
                        '1' => $odds['1'] ?? '-',
                        'X' => $odds['X'] ?? '-',
                        '2' => $odds['2'] ?? '-',
                    ],
                ];
                break; // Only take first 1X2 market per event
            }
        }
    }

    if (empty($events)) {
        return ['message' => 'No 1X2 markets found'];
    }

    return $events;
}