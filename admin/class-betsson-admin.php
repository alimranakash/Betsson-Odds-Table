<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Betsson_Admin {
    public function __construct() {
        add_action('admin_menu', [$this, 'menu']);
        add_action('admin_init', [$this, 'settings']);
    }

    public function menu() {
        add_options_page(
            'Betsson Odds Table',
            'Betsson Odds Table',
            'manage_options',
            'betsson-odds-settings',
            [$this, 'page']
        );
    }

    public function settings() {
        register_setting('betsson_settings', 'betsson_settings');
        add_settings_section('betsson_section', 'API Settings', null, 'betsson-odds-settings');

        add_settings_field('ocb', 'OCB Code', [$this, 'field'], 'betsson-odds-settings', 'betsson_section', ['id'=>'ocb']);
        add_settings_field('segment', 'Segment ID', [$this, 'field'], 'betsson-odds-settings', 'betsson_section', ['id'=>'segment']);
        add_settings_field('api_host', 'API Host', [$this, 'field'], 'betsson-odds-settings', 'betsson_section', ['id'=>'api_host']);
        add_settings_field('debug', 'Debug Mode', [$this, 'field'], 'betsson-odds-settings', 'betsson_section', ['id'=>'debug', 'type'=>'checkbox']);
    }

    public function field($args) {
        $options = get_option('betsson_settings');
        $id = $args['id'];
        $type = $args['type'] ?? 'text';
        $value = $options[$id] ?? '';

        if ($type === 'checkbox') {
            echo '<input type="checkbox" name="betsson_settings['.$id.']" value="1" '.checked($value, 1, false).' />';
        } else {
            echo '<input type="text" name="betsson_settings['.$id.']" value="'.esc_attr($value).'" class="regular-text" />';
        }
    }

    public function page() {
        ?>
        <div class="wrap">
            <h2>Betsson Odds Table Settings</h2>
            <form method="post" action="options.php">
                <?php
                settings_fields('betsson_settings');
                do_settings_sections('betsson-odds-settings');
                submit_button();
                ?>
            </form>
        </div>
        <?php
    }
}

