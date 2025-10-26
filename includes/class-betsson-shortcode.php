<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Betsson_Shortcode {
    public function __construct() {
        add_shortcode('betsson_odds_table', [$this, 'render']);
        add_action('wp_enqueue_scripts', [$this, 'assets']);
    }

    public function assets() {
        // adjust path if your CSS is located elsewhere
        wp_enqueue_style('betsson-css', BETSSON_PLUGIN_URL . 'assets.css');
        wp_enqueue_script('betsson-js', BETSSON_PLUGIN_URL . 'assets.js', ['jquery'], '1.0', true);
    }

    public function render() {
        $events = Betsson_API::get_events();
        ob_start();
        ?>
        <div class="betsson-table">
            <div class="betsson-header">
                <h3>Κέντρο Αποδόσεων</h3>
                <div class="betsson-logo">by betsson</div>
            </div>

            <div class="betsson-tabs">
                <div class="betsson-tab active">Ποδόσφαιρο</div>
                <!-- <div class="betsson-tab">Μπάσκετ</div> -->
            </div>

            <div class="betsson-filter">
                <label for="betsson-date">Filter by Date:</label>
                <input type="date" id="betsson-date" value="<?php echo esc_attr(date('Y-m-d')); ?>" placeholder="Select date" />
                <button type="button" id="betsson-clear-filter" class="betsson-clear-btn">Show All</button>
            </div>

            <div class="betsson-table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ΑΓΩΝΑΣ</th>
                            <th>ΗΜΕΡΟΜΗΝΙΑ</th>
                            <th>1</th>
                            <th>X</th>
                            <th>2</th>
                            <th>LIVE</th>
                        </tr>
                    </thead>
                    <tbody>
                <?php
                if (empty($events) || !is_array($events)) {
                    echo '<tr><td colspan="6" style="text-align:center; padding:30px;">No matches found.</td></tr>';
                } else {
                    $rows_printed = 0;
                    foreach ($events as $e) {
                        // If API returned an error/message element, show it
                        if (isset($e['error'])) {
                            echo '<tr><td colspan="6" style="text-align:center; padding:30px;">'.esc_html($e['error']).'</td></tr>';
                            continue;
                        }
                        if (isset($e['message'])) {
                            echo '<tr><td colspan="6" style="text-align:center; padding:30px;">'.esc_html($e['message']).'</td></tr>';
                            continue;
                        }

                        // Safe extraction with fallbacks
                        $match = $e['match'] ?? $e['market_name'] ?? 'Unknown Match';
                        $time  = $e['time'] ?? '-';

                        // Filter out league/competition names (they don't have " - " or "vs" in them)
                        // Actual matches have format like "Team A - Team B" or "Team A vs Team B"
                        if (stripos($match, ' - ') === false && stripos($match, ' vs ') === false && stripos($match, ' v ') === false) {
                            // This is likely a league/competition name, skip it
                            continue;
                        }

                        // Extract date from time for filtering
                        $match_date = '';
                        if ($time !== '-' && strtotime($time)) {
                            $match_date = date('Y-m-d', strtotime($time));
                        }

                        // Prepare 1X2 values (may be missing for outright markets)
                        $odds1 = $e['odds']['1']['price'] ?? null;
                        $link1 = $e['odds']['1']['link']  ?? '#';

                        $oddsX = $e['odds']['X']['price'] ?? null;
                        $linkX = $e['odds']['X']['link']  ?? '#';

                        $odds2 = $e['odds']['2']['price'] ?? null;
                        $link2 = $e['odds']['2']['link']  ?? '#';

                        // Render row: if 1X2 exists show them, otherwise show '-' in those columns
                        echo '<tr class="match-row" data-match-date="'.esc_attr($match_date).'">';
                        echo '<td class="match-cell">';
                        echo '<div class="betsson-icon">B</div>';
                        echo '<div class="betsson-chart-icon">📊</div>';
                        echo '<div class="match-name">'.esc_html($match).'</div>';
                        echo '</td>';
                        echo '<td class="match-time">'.esc_html($time).'</td>';

                        if ($odds1 !== null) {
                            printf('<td><a href="%s" target="_blank" class="odds-cell">%s</a></td>', esc_url($link1), esc_html($odds1));
                        } else {
                            echo '<td><span class="odds-cell">-</span></td>';
                        }

                        if ($oddsX !== null) {
                            printf('<td><a href="%s" target="_blank" class="odds-cell">%s</a></td>', esc_url($linkX), esc_html($oddsX));
                        } else {
                            echo '<td><span class="odds-cell">-</span></td>';
                        }

                        if ($odds2 !== null) {
                            printf('<td><a href="%s" target="_blank" class="odds-cell">%s</a></td>', esc_url($link2), esc_html($odds2));
                        } else {
                            echo '<td><span class="odds-cell">-</span></td>';
                        }

                        echo '<td class="live-cell">-</td>';
                        echo '</tr>';
                        $rows_printed++;
                    }

                    if ($rows_printed === 0) {
                        echo '<tr><td colspan="6" style="text-align:center; padding:30px;">No matches found.</td></tr>';
                    }
                }
                ?>
                </tbody>
            </table>
            </div><!-- .betsson-table-wrapper -->
        </div>
        <?php
        return ob_get_clean();
    }
}
