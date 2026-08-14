<?php
/**
 * Plugin Name: SB Social Share URLs
 * Plugin URI:  https://github.com/shemantabhowmik
 * Description: Lightweight shortcodes for dynamic Facebook and Twitter/X share URLs with GenerateBlocks link parsing support.
 * Version:     1.0.0
 * Author:      Shemanta Bhowmik
 * Text Domain: sb-social-share-urls
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

/**
 * Shortcode for Facebook Share URL
 */
function gp_facebook_share_url( $atts ) {
    global $post;

    $atts = shortcode_atts( array(
        'id' => ! empty( $post->ID ) ? $post->ID : get_the_ID(),
    ), $atts, 'facebook_share_url' );

    $post_id = intval( $atts['id'] );

    if ( ! $post_id ) {
        return '#';
    }

    return 'https://www.facebook.com/sharer/sharer.php?u=' . urlencode( get_permalink( $post_id ) );
}
add_shortcode( 'facebook_share_url', 'gp_facebook_share_url' );

/**
 * Shortcode for Twitter / X Share URL
 */
function gp_twitter_share_url( $atts ) {
    global $post;

    $atts = shortcode_atts( array(
        'id' => ! empty( $post->ID ) ? $post->ID : get_the_ID(),
    ), $atts, 'twitter_share_url' );

    $post_id = intval( $atts['id'] );

    if ( ! $post_id ) {
        return '#';
    }

    $post_url   = urlencode( get_permalink( $post_id ) );
    $post_title = urlencode( get_the_title( $post_id ) );

    return "https://twitter.com/intent/tweet?text={$post_title}&url={$post_url}";
}
add_shortcode( 'twitter_share_url', 'gp_twitter_share_url' );

/**
 * Filter GenerateBlocks container attributes to allow shortcodes inside link fields
 */
add_filter( 'generateblocks_attr_container', function( $attributes, $settings ) {
    if ( ! empty( $attributes['href'] ) ) {
        $attributes['href'] = do_shortcode( $attributes['href'] );
    }
    return $attributes;
}, 10, 2 );