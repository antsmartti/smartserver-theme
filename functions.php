<?php
/**
 * SmartServer theme functions.
 *
 * This is a block child theme: design tokens live in theme.json, layout in
 * templates/template parts, and content patterns in patterns/. No styles or
 * scripts are enqueued from PHP - WordPress loads the parent and child
 * theme.json design systems automatically.
 *
 * @package SmartServer
 */

if ( ! function_exists( 'smartserver_register_pattern_categories' ) ) {
	/**
	 * Register the SmartServer block pattern category.
	 */
	function smartserver_register_pattern_categories() {
		if ( function_exists( 'register_block_pattern_category' ) ) {
			register_block_pattern_category(
				'smartserver',
				array(
					'label'       => __( 'SmartServer', 'smartserver' ),
					'description' => __( 'SmartServeri mustrid', 'smartserver' ),
				)
			);
		}
	}
}
add_action( 'init', 'smartserver_register_pattern_categories' );
