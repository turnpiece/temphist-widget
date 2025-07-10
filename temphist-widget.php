<?php
/**
 * Plugin Name: TempHist Widget
 * Description: Embed a historical temperature widget using a Gutenberg block.
 * Version: 1.1.0
 * Author: Your Name
 */

defined( 'ABSPATH' ) || exit;

function temphist_enqueue_assets() {
    wp_enqueue_style(
        'temphist-style',
        plugins_url('css/style.css', __FILE__),
        [],
        null
    );

    wp_enqueue_script(
        'chartjs',
        'https://cdn.jsdelivr.net/npm/chart.js',
        [],
        null,
        true
    );

    wp_enqueue_script(
        'chartjs-annotation',
        'https://cdn.jsdelivr.net/npm/chartjs-plugin-annotation@1.4.0/dist/chartjs-plugin-annotation.min.js',
        ['chartjs'],
        null,
        true
    );

    wp_enqueue_script(
        'temphist-app',
        plugins_url('js/app.js', __FILE__),
        ['chartjs', 'chartjs-annotation'],
        null,
        true
    );
}
add_action('wp_enqueue_scripts', 'temphist_enqueue_assets');

function temphist_register_block() {
    register_block_type(__DIR__ . '/build');
}
add_action('init', 'temphist_register_block');
