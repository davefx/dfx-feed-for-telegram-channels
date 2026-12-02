<?php
/**
 * Tests for the settings page's script (issue #31: the buttons did nothing).
 *
 * @package DFX_Feed_For_Telegram_Channels
 */

/**
 * The settings page's inline script.
 */
class Test_Settings_Scripts extends WP_UnitTestCase {

	/**
	 * Inline script attached after the settings handle.
	 *
	 * @return string
	 */
	private function inline_script() {
		wp_deregister_script( 'dfxfftc-settings' );
		\DFXFFTC\Settings::instance()->enqueue_settings_scripts();
		return implode( "\n", (array) wp_scripts()->get_data( 'dfxfftc-settings', 'after' ) );
	}

	/**
	 * The script loads in the footer, after the buttons exist.
	 */
	public function test_script_loads_in_the_footer() {
		$this->inline_script();
		$this->assertSame( 1, wp_scripts()->get_data( 'dfxfftc-settings', 'group' ) );
	}

	/**
	 * The script waits for the DOM, wherever it ends up printed.
	 */
	public function test_script_waits_for_the_dom() {
		$this->assertStringContainsString( 'DOMContentLoaded', $this->inline_script() );
	}

	/**
	 * On the "More plugins" tab the buttons are not there: the script must not throw.
	 */
	public function test_script_skips_missing_buttons() {
		$js = $this->inline_script();
		$this->assertMatchesRegularExpression( '/if\s*\(\s*testBtn\s*\)/', $js );
		$this->assertMatchesRegularExpression( '/if\s*\(\s*reloadForm\s*\)/', $js );
	}
}
