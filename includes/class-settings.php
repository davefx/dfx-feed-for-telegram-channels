<?php
namespace DFXFFTC;
if (!defined('ABSPATH')) exit;

class Settings {
    private static $instance = null;
    public static function instance() {
        if (self::$instance === null) self::$instance = new self();
        return self::$instance;
    }

    public function enqueue_settings_scripts() {
        // In the footer and after DOMContentLoaded, so the buttons exist when the script looks for them (issue #31).
        wp_register_script('dfxfftc-settings', false, [], DFXFFTC_VER, ['in_footer' => true]);
        wp_enqueue_script('dfxfftc-settings');
        $i18n = [
            'testing'   => __('Testing…', 'dfx-feed-for-telegram-channels'),
            'reloading' => __('Reloading messages. This may take a moment.', 'dfx-feed-for-telegram-channels'),
            /* translators: %s: error message. */
            'failed'    => __('Failed: %s', 'dfx-feed-for-telegram-channels'),
            /* translators: %s: error message. */
            'error'     => __('Error: %s', 'dfx-feed-for-telegram-channels'),
            'testNonce' => wp_create_nonce('dfxfftc_test'),
        ];
        wp_add_inline_script('dfxfftc-settings', 'var dfxfftcSettings = ' . wp_json_encode($i18n) . ";
          document.addEventListener('DOMContentLoaded', function(){
            var t = window.dfxfftcSettings;
            var testBtn = document.getElementById('dfxfftc-test-btn');
            var reloadForm = document.getElementById('dfxfftc-reload-form');
            if (testBtn) testBtn.addEventListener('click', function(e){
                e.preventDefault();
                document.getElementById('dfxfftc-test-result').textContent = t.testing;
                fetch(ajaxurl + '?action=dfxfftc_test&_wpnonce=' + encodeURIComponent(t.testNonce))
                  .then(function(r){return r.json();})
                  .then(function(resp){
                    document.getElementById('dfxfftc-test-result').innerHTML = resp.success ? '<span style=\"color:green\">'+resp.data+'</span>' : '<span style=\"color:red\">'+resp.data+'</span>';
                  });
            });
            if (reloadForm) reloadForm.addEventListener('submit', function(e){
                e.preventDefault();
                var resultDiv = document.getElementById('dfxfftc-reload-result');
                var btn = document.getElementById('dfxfftc-reload-btn');
                btn.disabled = true;
                resultDiv.innerHTML = '<span style=\"color:blue;\">' + t.reloading + '</span>';
                var data = new FormData(this);
                data.append('action', 'dfxfftc_reload');
                fetch(ajaxurl, { method: 'POST', body: data })
                .then(function(r){return r.json();})
                .then(function(resp){
                    btn.disabled = false;
                    resultDiv.innerHTML = resp.success ? '<span style=\"color:green;\">'+resp.data+'</span>' : '<span style=\"color:red;\">' + t.failed.replace('%s', resp.data) + '</span>';
                })
                .catch(function(err) {
                    btn.disabled = false;
                    resultDiv.innerHTML = '<span style=\"color:red;\">' + t.error.replace('%s', err.message) + '</span>';
                });
            });
          });
        ");
    }

    public function register() {
        register_setting('dfxfftc', 'dfxfftc_bot_token', [
            'type'              => 'string',
            'sanitize_callback' => [$this, 'sanitize_bot_token'],
            'default'           => '',
        ]);
        register_setting('dfxfftc', 'dfxfftc_default_count', [
            'type'              => 'integer',
            'sanitize_callback' => [$this, 'sanitize_default_count'],
            'default'           => 10,
        ]);
        register_setting('dfxfftc', 'dfxfftc_channel', [
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default'           => '',
        ]);
    }

    public function sanitize_bot_token($value) {
        // Bot tokens are of the form `<bot_id>:<secret>` — strip whitespace and
        // any character that can't appear in a real token.
        $value = trim((string) $value);
        return preg_replace('/[^A-Za-z0-9:_\-]/', '', $value);
    }

    public function sanitize_default_count($value) {
        $value = absint($value);
        if ($value < 1) {
            return 10;
        }
        if ($value > 100) {
            return 100;
        }
        return $value;
    }

    public function render_page() {
        $bot_token = (string) get_option('dfxfftc_bot_token', '');
        $channel = esc_attr(get_option('dfxfftc_channel', ''));
        ?>
        <div class="wrap">
            <h1><?php esc_html_e('DFX Feed for Telegram Channels', 'dfx-feed-for-telegram-channels'); ?></h1>

            <?php
            // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only tab switch.
            $tab = isset($_GET['tab']) ? sanitize_key(wp_unslash($_GET['tab'])) : '';
            ?>
            <nav class="nav-tab-wrapper">
                <a href="<?php echo esc_url(admin_url('admin.php?page=dfxfftc')); ?>" class="nav-tab<?php echo 'more-plugins' !== $tab ? ' nav-tab-active' : ''; ?>"><?php esc_html_e('Settings', 'dfx-feed-for-telegram-channels'); ?></a>
                <a href="<?php echo esc_url(admin_url('admin.php?page=dfxfftc&tab=more-plugins')); ?>" class="nav-tab<?php echo 'more-plugins' === $tab ? ' nav-tab-active' : ''; ?>"><?php echo esc_html(dfx_plugin_showcase_label()); ?></a>
            </nav>

            <?php
            if ('more-plugins' === $tab) {
                dfx_plugin_showcase_render(['exclude' => 'telegram-feed']);
                echo '</div>';
                return;
            }
            ?>

            <h2><?php esc_html_e('How to set up your Telegram bot', 'dfx-feed-for-telegram-channels'); ?></h2>
            <ol>
                <li><?php
                    /* translators: %s: link to @BotFather. */
                    printf(esc_html__('Open Telegram and chat with %s.', 'dfx-feed-for-telegram-channels'), '<a href="https://t.me/botfather" target="_blank" rel="noopener">@BotFather</a>');
                ?></li>
                <li><?php
                    /* translators: %s: the /newbot command. */
                    printf(esc_html__('Send %s, follow the instructions and copy your bot token.', 'dfx-feed-for-telegram-channels'), '<code>/newbot</code>');
                ?></li>
                <li><?php esc_html_e('Paste the bot token below and click "Save Settings".', 'dfx-feed-for-telegram-channels'); ?></li>
                <li><?php
                    /* translators: %s: Telegram menu path (channel → Administrators → Add Admin → bot username). */
                    printf(esc_html__('Add your bot as an administrator of each Telegram channel you want to display (%s).', 'dfx-feed-for-telegram-channels'), esc_html__('channel → Administrators → Add Admin → your bot\'s username', 'dfx-feed-for-telegram-channels'));
                ?></li>
                <li><?php
                    /* translators: %s: example shortcode. */
                    printf(esc_html__('Use any channel your bot is in by giving its username in the shortcode or block (for example, %s).', 'dfx-feed-for-telegram-channels'), '<code>[dfxfftc_channel_feed channel="@yourchannel"]</code>');
                ?></li>
            </ol>

            <form method="post" action="options.php">
                <?php settings_fields('dfxfftc'); do_settings_sections('dfxfftc'); ?>
                <table class="form-table">
                    <tr>
                        <th><?php esc_html_e('Telegram Bot Token', 'dfx-feed-for-telegram-channels'); ?></th>
                        <td><input type="text" name="dfxfftc_bot_token" value="<?php echo esc_attr($bot_token); ?>" size="50" autocomplete="off"/></td>
                    </tr>
                    <tr>
                        <th><?php esc_html_e('Test Channel Username (optional)', 'dfx-feed-for-telegram-channels'); ?></th>
                        <td>
                            <input type="text" name="dfxfftc_channel" value="<?php echo esc_attr($channel); ?>" size="32" autocomplete="off" placeholder="@yourchannel"/>
                            <p class="description"><?php esc_html_e('This field is only used for connection testing below. You can specify any channel directly in your shortcodes or blocks.', 'dfx-feed-for-telegram-channels'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th><?php esc_html_e('Default Message Count', 'dfx-feed-for-telegram-channels'); ?></th>
                        <td><input type="number" name="dfxfftc_default_count" value="<?php echo esc_attr(get_option('dfxfftc_default_count', 10)); ?>" min="1" max="100"/></td>
                    </tr>
                </table>
                <?php submit_button(__('Save Settings', 'dfx-feed-for-telegram-channels')); ?>
            </form>

            <hr />
            <h3><?php esc_html_e('Test your configuration', 'dfx-feed-for-telegram-channels'); ?></h3>
            <button class="button" id="dfxfftc-test-btn"><?php esc_html_e('Test Connection', 'dfx-feed-for-telegram-channels'); ?></button>
            <div id="dfxfftc-test-result"></div>

            <hr />
            <h3><?php esc_html_e('Reload Messages from Telegram', 'dfx-feed-for-telegram-channels'); ?></h3>
            <p><?php esc_html_e('Fetch all available messages from the channel and save them to the database. This will sync new messages and update existing ones.', 'dfx-feed-for-telegram-channels'); ?></p>
            <form id="dfxfftc-reload-form" method="post">
                <input type="text" name="channel" value="<?php echo esc_attr($channel);?>" placeholder="@channelusername" style="width: 300px;" />
                <button class="button button-primary" id="dfxfftc-reload-btn"><?php esc_html_e('Reload All Messages', 'dfx-feed-for-telegram-channels'); ?></button>
                <?php wp_nonce_field('dfxfftc_reload', 'dfxfftc_reload_nonce'); ?>
            </form>
            <div id="dfxfftc-reload-result"></div>
            <hr>
            <h4><?php esc_html_e('Troubleshooting', 'dfx-feed-for-telegram-channels'); ?></h4>
            <ul>
                <li><?php esc_html_e('If the test fails, check your bot token and make sure the bot is an administrator or member of your channel.', 'dfx-feed-for-telegram-channels'); ?></li>
                <li><?php esc_html_e('The Telegram Bot API only receives messages posted after your bot joins the channel: earlier history is not available.', 'dfx-feed-for-telegram-channels'); ?></li>
            </ul>
        </div>
        <?php
    }

    public function ajax_test_bot_channel() {
        // The test calls Telegram and stores the messages it gets: administrators only.
        check_ajax_referer('dfxfftc_test');
        if (!current_user_can('manage_options')) {
            wp_send_json_error(__('You are not allowed to do this.', 'dfx-feed-for-telegram-channels'), 403);
        }
        $bot_token = get_option('dfxfftc_bot_token', '');
        $channel = get_option('dfxfftc_channel', '');
        if (!$bot_token || !$channel) {
            wp_send_json_error(__('Please set both the bot token and the test channel.', 'dfx-feed-for-telegram-channels'));
        }
        
        $results = [];
        
        // Try to fetch channel info
        $url = "https://api.telegram.org/bot" . urlencode($bot_token) . "/getChat?chat_id=" . urlencode($channel);
        $resp = wp_remote_get($url);
        if (is_wp_error($resp)) {
            /* translators: %s: error message. */
            wp_send_json_error(sprintf(__('Network error: %s', 'dfx-feed-for-telegram-channels'), esc_html($resp->get_error_message())));
        }
        $body = json_decode(wp_remote_retrieve_body($resp), true);
        if (!isset($body['ok']) || !$body['ok']) {
            /* translators: %s: error message from Telegram. */
            wp_send_json_error(sprintf(__('Telegram returned an error: %s', 'dfx-feed-for-telegram-channels'), esc_html($body['description'] ?? __('Unknown error.', 'dfx-feed-for-telegram-channels'))));
        }
        
        $channel_title = $body['result']['title'] ?? $channel;
        $channel_type = $body['result']['type'] ?? 'unknown';
        /* translators: 1: channel title, 2: chat type (channel, supergroup…). */
        $results[] = '<strong>✓ ' . esc_html__('Channel found:', 'dfx-feed-for-telegram-channels') . '</strong> ' . sprintf(esc_html__('%1$s (type: %2$s)', 'dfx-feed-for-telegram-channels'), esc_html($channel_title), esc_html($channel_type));
        
        // Check if bot is an administrator
        $bot_info_url = "https://api.telegram.org/bot" . urlencode($bot_token) . "/getMe";
        $bot_resp = wp_remote_get($bot_info_url);
        if (!is_wp_error($bot_resp)) {
            $bot_body = json_decode(wp_remote_retrieve_body($bot_resp), true);
            if (isset($bot_body['ok']) && $bot_body['ok']) {
                $bot_id = $bot_body['result']['id'];
                $bot_username = $bot_body['result']['username'] ?? 'Unknown';
                
                // Check bot's status in the channel
                $member_url = "https://api.telegram.org/bot" . urlencode($bot_token) . "/getChatMember?chat_id=" . urlencode($channel) . "&user_id=" . $bot_id;
                $member_resp = wp_remote_get($member_url);
                if (!is_wp_error($member_resp)) {
                    $member_body = json_decode(wp_remote_retrieve_body($member_resp), true);
                    if (isset($member_body['ok']) && $member_body['ok']) {
                        $status = $member_body['result']['status'] ?? 'unknown';
                        if ($status === 'administrator' || $status === 'creator') {
                            /* translators: %s: bot username. */
                            $results[] = '<strong>✓ ' . esc_html__('Bot is an administrator:', 'dfx-feed-for-telegram-channels') . '</strong> ' . sprintf(esc_html__('@%s has administrator rights.', 'dfx-feed-for-telegram-channels'), esc_html($bot_username));
                        } else {
                            /* translators: 1: bot username, 2: member status in the channel. */
                            $results[] = '<strong>⚠ ' . esc_html__('Bot status:', 'dfx-feed-for-telegram-channels') . '</strong> ' . sprintf(esc_html__('@%1$s is %2$s (it should be an administrator for full access).', 'dfx-feed-for-telegram-channels'), esc_html($bot_username), esc_html($status));
                        }
                    }
                }
            }
        }
        
        // Fetch and count accessible messages
        $messages = API::instance()->fetch_channel_messages($channel, 100);
        $message_count = count($messages);
        
        if ($message_count > 0) {
            /* translators: %d: number of messages. */
            $results[] = '<strong>✓ ' . esc_html__('Accessible messages:', 'dfx-feed-for-telegram-channels') . '</strong> ' . esc_html(sprintf(_n('%d message currently available.', '%d messages currently available.', $message_count, 'dfx-feed-for-telegram-channels'), $message_count));
            
            // Show info about the most recent message
            if (isset($messages[0])) {
                $latest = $messages[0];
                $date = date('Y-m-d H:i:s', $latest['date']);
                $preview = mb_substr($latest['text'] ?? '', 0, 50);
                if (strlen($latest['text'] ?? '') > 50) $preview .= '...';
                $results[] = '<strong>' . esc_html__('Latest message:', 'dfx-feed-for-telegram-channels') . '</strong> ' . esc_html($date) . ' - "' . esc_html($preview) . '"';
            }
        } else {
            $results[] = '<strong>⚠ ' . esc_html__('No messages:', 'dfx-feed-for-telegram-channels') . '</strong> ' . esc_html__('No messages are accessible right now. Make sure that:', 'dfx-feed-for-telegram-channels')
                . '<ul style="margin-top:5px;"><li>' . esc_html__('the bot was added to the channel;', 'dfx-feed-for-telegram-channels') . '</li>'
                . '<li>' . esc_html__('messages were posted after the bot was added;', 'dfx-feed-for-telegram-channels') . '</li>'
                . '<li>' . esc_html__('the bot has the permissions it needs.', 'dfx-feed-for-telegram-channels') . '</li></ul>';
        }
        
        wp_send_json_success(implode('<br>', $results));
    }
    
    public function ajax_reload_messages() {
        check_ajax_referer('dfxfftc_reload', 'dfxfftc_reload_nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error(__('You are not allowed to do this.', 'dfx-feed-for-telegram-channels'), 403);
        }
        
        $bot_token = get_option('dfxfftc_bot_token', '');
        $channel = sanitize_text_field($_POST['channel'] ?? '');
        
        if (!$bot_token || !$channel) {
            wp_send_json_error(__('Please set both the bot token and the channel.', 'dfx-feed-for-telegram-channels'));
        }
        
        // Fetch all available messages (limit to 100 for safety)
        $messages = API::instance()->fetch_channel_messages($channel, 100);
        
        if (empty($messages)) {
            wp_send_json_error(__('No messages found. Make sure the bot is an administrator and that messages were posted after the bot was added.', 'dfx-feed-for-telegram-channels'));
        }
        
        $count = count($messages);
        $new_count = 0;
        $updated_count = 0;
        
        // Messages are already stored by the API, but let's count them
        foreach ($messages as $msg) {
            // Check if message already exists
            $existing = get_posts([
                'post_type' => 'dfxfftc_message',
                'meta_query' => [
                    'relation' => 'AND',
                    [
                        'key' => '_dfxfftc_channel',
                        'value' => $channel,
                    ],
                    [
                        'key' => '_dfxfftc_message_id',
                        'value' => $msg['id'],
                    ],
                ],
                'posts_per_page' => 1,
            ]);
            
            if (empty($existing)) {
                $new_count++;
            } else {
                $updated_count++;
            }
        }
        
        wp_send_json_success(sprintf(
            __('Successfully reloaded %d messages from channel %s. New: %d, Updated: %d', 'dfx-feed-for-telegram-channels'),
            $count,
            '<strong>' . esc_html($channel) . '</strong>',
            $new_count,
            $updated_count
        ));
    }
}