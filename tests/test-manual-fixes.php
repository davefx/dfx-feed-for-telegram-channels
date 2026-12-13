<?php
/**
 * Bugs found while writing the user manual (December 2026).
 *
 * @package DFX_Feed_For_Telegram_Channels
 */

/**
 * Author column, translations, Elementor widgets, wrong menu paths and the test button's permissions.
 */
class Test_Manual_Fixes extends WP_Ajax_UnitTestCase {

	/**
	 * Strings that went through gettext with the plugin's text domain.
	 *
	 * @var string[]
	 */
	private $translated = array();

	/**
	 * Records the plugin's gettext calls.
	 */
	public function set_up() {
		parent::set_up();
		$this->translated = array();
		// admin_init checks WordPress.org for updates during AJAX tests: never let a request out.
		add_filter(
			'pre_http_request',
			static function () {
				return new WP_Error( 'blocked', 'No HTTP in tests.' );
			},
			99
		);
		add_filter(
			'gettext_dfx-feed-for-telegram-channels',
			function ( $translation, $text ) {
				$this->translated[] = $text;
				return $translation;
			},
			10,
			2
		);
	}

	/**
	 * Renders the Author column for a message with the given author meta.
	 *
	 * @param array $author Author meta as the API stores it.
	 * @return string
	 */
	private function author_cell( array $author ) {
		require_once ABSPATH . 'wp-admin/includes/class-wp-list-table.php';
		require_once ABSPATH . 'wp-admin/includes/class-wp-posts-list-table.php';
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$post_id = self::factory()->post->create( array( 'post_type' => 'dfxfftc_message', 'post_author' => 0 ) );
		update_post_meta( $post_id, '_dfxfftc_author', $author );

		// Render the row the way the admin list does, so WordPress's own column handlers take part.
		set_current_screen( 'edit-dfxfftc_message' );
		\DFXFFTC\PostType::instance()->register();
		$table = new WP_Posts_List_Table( array( 'screen' => 'edit-dfxfftc_message' ) );
		ob_start();
		$table->single_row( get_post( $post_id ) );
		$row = (string) ob_get_clean();
		set_current_screen( 'front' );

		$this->assertSame( 1, preg_match( '#<td class=["\']([^"\']*)\bcolumn-([a-z_]*author[a-z_]*)\b[^"\']*["\'][^>]*>(.*?)</td>#s', $row, $cell ), 'the row has an author column' );
		return trim( wp_strip_all_tags( $cell[3] ) );
	}

	/**
	 * Channel posts carry a signature: the column shows it.
	 */
	public function test_author_column_shows_the_signature() {
		$this->assertSame( 'Ana Ruiz', $this->author_cell( array( 'signature' => 'Ana Ruiz' ) ) );
	}

	/**
	 * Group-style authors carry first name, last name and username: the column shows them.
	 */
	public function test_author_column_shows_name_and_username() {
		$this->assertSame(
			'Ana Ruiz (@anaruiz)',
			$this->author_cell(
				array(
					'first_name' => 'Ana',
					'last_name'  => 'Ruiz',
					'username'   => 'anaruiz',
				)
			)
		);
	}

	/**
	 * The block editor panels load their translations.
	 */
	public function test_block_editor_scripts_load_translations() {
		foreach ( array( 'dfxfftc/channel-feed', 'dfxfftc/channel-browser' ) as $block ) {
			if ( WP_Block_Type_Registry::get_instance()->is_registered( $block ) ) {
				unregister_block_type( $block );
			}
		}
		\DFXFFTC\Blocks::instance()->register();
		foreach ( array( 'dfxfftc-channel-feed-block', 'dfxfftc-channel-browser-block' ) as $handle ) {
			$this->assertTrue( wp_script_is( $handle, 'registered' ), "$handle is registered" );
			$this->assertSame( 'dfx-feed-for-telegram-channels', wp_scripts()->registered[ $handle ]->textdomain, "$handle has translations" );
		}
	}

	/**
	 * The "no token" error sends people to the menu that exists.
	 */
	public function test_missing_token_error_names_the_real_menu() {
		delete_option( 'dfxfftc_bot_token' );
		$html = \DFXFFTC\Shortcodes::instance()->shortcode_channel_feed( array( 'channel' => '@example' ) );
		$this->assertStringContainsString( 'Telegram Messages', $html );
		$this->assertStringNotContainsString( 'DFX Telegram Feed', $html );
	}

	/**
	 * Current Elementor has no Core\Schemes classes: using them is a fatal error in the editor.
	 */
	public function test_elementor_widgets_do_not_use_removed_schemes() {
		foreach ( glob( dirname( __DIR__ ) . '/includes/elementor/*.php' ) as $file ) {
			$this->assertStringNotContainsString( 'Core\\Schemes', (string) file_get_contents( $file ), basename( $file ) );
		}
	}

	/**
	 * The readme points to the menu that exists.
	 */
	public function test_readme_names_the_real_menu() {
		$readme = (string) file_get_contents( dirname( __DIR__ ) . '/readme.txt' );
		$this->assertStringNotContainsString( 'Settings → Telegram Feed', $readme );
		$this->assertStringContainsString( 'Telegram Messages → Settings', $readme );
	}

	/**
	 * The settings page texts are translatable.
	 */
	public function test_settings_page_texts_are_translatable() {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		ob_start();
		\DFXFFTC\Settings::instance()->render_page();
		ob_end_clean();
		foreach ( array( 'How to set up your Telegram bot', 'Troubleshooting' ) as $text ) {
			$this->assertContains( $text, $this->translated, $text );
		}
	}

	/**
	 * The settings page script's messages are translatable.
	 */
	public function test_settings_script_texts_are_translatable() {
		wp_deregister_script( 'dfxfftc-settings' );
		\DFXFFTC\Settings::instance()->enqueue_settings_scripts();
		foreach ( array( 'Testing…', 'Reloading messages. This may take a moment.' ) as $text ) {
			$this->assertContains( $text, $this->translated, $text );
		}
	}

	/**
	 * Runs the "Test Connection" AJAX action and returns its JSON response.
	 *
	 * @return array
	 */
	private function run_test_action() {
		try {
			$this->_handleAjax( 'dfxfftc_test' );
		} catch ( WPAjaxDieContinueException $e ) {
			unset( $e );
		} catch ( WPAjaxDieStopException $e ) {
			unset( $e );
		}
		return (array) json_decode( $this->_last_response, true );
	}

	/**
	 * A subscriber cannot run the connection test (it calls Telegram and stores messages).
	 */
	public function test_connection_test_needs_manage_options() {
		update_option( 'dfxfftc_bot_token', '123:abc' );
		update_option( 'dfxfftc_channel', '@example' );
		$requests = 0;
		add_filter(
			'pre_http_request',
			function ( $pre, $args, $url ) use ( &$requests ) {
				if ( false !== strpos( $url, 'api.telegram.org' ) ) {
					++$requests;
				}
				return $pre;
			},
			10,
			3
		);
		$this->_setRole( 'subscriber' );
		$_GET['_wpnonce'] = wp_create_nonce( 'dfxfftc_test' );
		$response         = $this->run_test_action();
		$this->assertFalse( $response['success'] ?? true );
		$this->assertSame( 0, $requests );
	}

	/**
	 * Without the nonce the test does not run either.
	 */
	public function test_connection_test_needs_a_nonce() {
		update_option( 'dfxfftc_bot_token', '123:abc' );
		update_option( 'dfxfftc_channel', '@example' );
		$this->_setRole( 'administrator' );
		unset( $_GET['_wpnonce'], $_REQUEST['_wpnonce'] );
		$this->expectException( WPAjaxDieStopException::class );
		$this->_handleAjax( 'dfxfftc_test' );
	}

	/**
	 * The AJAX error texts are translatable.
	 */
	public function test_connection_test_errors_are_translatable() {
		delete_option( 'dfxfftc_bot_token' );
		$this->_setRole( 'administrator' );
		$_GET['_wpnonce']     = wp_create_nonce( 'dfxfftc_test' );
		$_REQUEST['_wpnonce'] = $_GET['_wpnonce'];
		$this->run_test_action();
		$this->assertContains( 'Please set both the bot token and the test channel.', $this->translated );
	}
}
