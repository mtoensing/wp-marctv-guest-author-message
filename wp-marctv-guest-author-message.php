<?php
/**
 * Plugin Name: Guest Author Message
 * Description: Displays a message if USP guest author is found on the post
 * Plugin URI:  https://marc.tv
 * Version:     0.4.1
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: guest-author-message
 * GitHub Plugin URI: mtoensing/wp-marctv-guest-author-message
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function marctv_wgam_add_info($content) {

	$post_id = get_the_ID();

	if ( is_single() AND metadata_exists( 'post', $post_id, 'user_submit_name' )) {

		$name =  get_post_meta( $post_id, 'user_submit_name', true );
		$html = '';
		$html .= '<p class="warning">';
		$html .= '<strong>Hinweis:</strong> Dieser Gastartikel stammt von ' . esc_html( $name ) . ' und wurde nicht von <a href="https://marc.tv/marc-toensing/">Marc</a> geschrieben.';
		$html .= '</p>';

		return $html . $content;

	} else {
		return $content;
	}

}

add_filter('the_content', 'marctv_wgam_add_info');
