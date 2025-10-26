<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Betsson_API {

    public static function get_events() {
        $opts    = get_option('betsson_settings');
        $ocb     = $opts['ocb'] ?? '0a444263-3b98-4e5b-a713-bdf56ebde42e';
        $segment = $opts['segment'] ?? '1422';
        $host    = rtrim($opts['api_host'] ?? 'https://aff-api-a.bpsgameserver.com', '/');

        $url = sprintf(
            '%s/isa/v2/%s/el/event?ocb=%s&categoryIds=1&eventPhase=1',
            $host,
            $segment,
            $ocb
        );

        $response = wp_remote_get($url, [
            'timeout' => 20,
            'headers' => [
                'Accept'  => 'application/json',
                'segment' => $segment,
                'ocb'     => $ocb,
            ]
        ]);

        if (is_wp_error($response)) {
            return [['error' => $response->get_error_message()]];
        }

        $data = json_decode(wp_remote_retrieve_body($response), true);
        if (empty($data['el'])) {
            return [['message' => 'No events found']];
        }

        $events = [];

        foreach ($data['el'] as $event) {
            $match_name = $event['en'] ?? '';
            $time       = isset($event['sd']) ? date('Y-m-d H:i', strtotime($event['sd'])) : '';
            $markets    = $event['ml'] ?? [];

            foreach ($markets as $market) {
                // Skip markets without selections
                if (empty($market['msl'])) {
                    continue;
                }

                $odds = [];

                foreach ($market['msl'] as $sel) {
                    // Case 1️⃣: Standard 1X2 market (Match Winner)
                    if (isset($sel['ocd']) && in_array($sel['ocd'], ['1', 'X', '2'])) {
                        $code = $sel['ocd'];
                        $odds[$code] = [
                            'label' => $code,
                            'price' => $sel['od'] ?? ($sel['msp'] ?? ''),
                            'link'  => self::affiliate_link($sel['msi'] ?? '', $ocb)
                        ];
                    }

                    // Case 2️⃣: Outright / Team-based market (like your JSON)
                    elseif (isset($sel['mst']) && isset($sel['msp'])) {
                        $odds[] = [
                            'team'  => $sel['mst'],
                            'price' => $sel['msp'],
                            'link'  => self::affiliate_link($sel['msi'] ?? '', $ocb)
                        ];
                    }
                }

                // If this market has valid odds, add event
                if (!empty($odds)) {
                    $events[] = [
                        'match' => $match_name,
                        'time'  => $time,
                        'odds'  => $odds,
                        'market_name' => $market['mn'] ?? ''
                    ];
                    break; // Only first relevant market per match
                }
            }
        }

        return $events;
    }

    private static function affiliate_link($selection_id, $ocb) {
        if (empty($selection_id)) return '#';
        $deeplink = urlencode("http://inroute.betsson.com/betslip_be_el?selectionId={$selection_id}&stake=10&type=single&betslip=1");
        return "https://record.betssongroupaffiliates.com/{$ocb}/1/?deeplink={$deeplink}";
    }
}
