<?php
/**
 * What ships to WordPress.org: .distignore feeds both the deploy action and build-zip.sh.
 *
 * @package DFX_Feed_For_Telegram_Channels
 */

/**
 * The release leaves out everything that is not the plugin.
 */
class Test_Distignore extends WP_UnitTestCase {

	/**
	 * Patterns listed in .distignore, without comments or blank lines.
	 *
	 * @return string[]
	 */
	private function patterns() {
		$lines = file( dirname( __DIR__ ) . '/.distignore', FILE_IGNORE_NEW_LINES );
		return array_values(
			array_filter(
				array_map( 'trim', $lines ),
				function ( $line ) {
					return '' !== $line && '#' !== $line[0];
				}
			)
		);
	}

	/**
	 * The user manual (docs/manual: Markdown, screenshots, the wp-env demo site) is not part of the plugin.
	 */
	public function test_docs_are_not_shipped() {
		$this->assertContains( '/docs', $this->patterns() );
	}

	/**
	 * build-zip.sh builds the zip from the same list.
	 */
	public function test_zip_script_uses_distignore() {
		$script = (string) file_get_contents( dirname( __DIR__ ) . '/build-zip.sh' );
		$this->assertStringContainsString( '--exclude-from=.distignore', $script );
	}
}
