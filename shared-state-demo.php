<?php
/**
 * Plugin Name: Shared State Demo
 * Description: Two Interactivity API widgets sharing one state namespace.
 *              Shortcodes: [selector_widget]  [reactor_widget]
 * Version:     1.0.0
 * Requires at least: 6.5
 */

defined( 'ABSPATH' ) || exit;

define( 'SSD_DIR', plugin_dir_path( __FILE__ ) );
define( 'SSD_URL', plugin_dir_url( __FILE__ ) );
define( 'SSD_VER', '1.0.0' );

// ─── Assets ────────────────────────────────────────────────────────────────
add_action( 'wp_enqueue_scripts', function () {
    wp_enqueue_style( 'ssd-style', SSD_URL . 'shared-state-demo.css', [], SSD_VER );

    wp_enqueue_script_module(
        'ssd-view',
        SSD_URL . 'shared-state-demo.js',
        [ '@wordpress/interactivity' ],
        SSD_VER
    );
} );

// ─── Demo data (replace with real CPT query in production) ─────────────────
function ssd_get_items(): array {
    return [
        [ 'id' => '1', 'title' => 'Velosipēds' ],
        [ 'id' => '2', 'title' => 'Skrejritenis' ],
        [ 'id' => '3', 'title' => 'Elektroskūteris' ],
        [ 'id' => '4', 'title' => 'Skrituļslidas' ],
        [ 'id' => '5', 'title' => 'Hoverboard' ],
        [ 'id' => '6', 'title' => 'Monoriteinis' ],
    ];
}

// ─── Shared state bootstrap (call once — safe to call from both shortcodes) ─
function ssd_init_shared_state(): void {
    static $done = false;
    if ( $done ) return;
    $done = true;

    $items = array_map( fn( $i ) => array_merge( $i, [ 'checked' => false ] ), ssd_get_items() );

    /**
     * SHARED NAMESPACE: 'shared-demo'
     * Both widgets read/write this same state object.
     * wp_interactivity_state() merges on repeated calls — safe.
     */
    wp_interactivity_state( 'shared-demo', [
        'items'           => $items,       // single source of truth
        'reactorPulsing'  => false,        // Widget 2 visual effect flag
        'selectorPulsing' => false,        // Widget 1 visual effect flag
    ] );
}

// ─── Shortcode: Widget 1 — Selector ─────────────────────────────────────────
add_shortcode( 'selector_widget', function () {
    ssd_init_shared_state();
    ob_start();
    include SSD_DIR . 'template-selector.php';
    return ob_get_clean();
} );

// ─── Shortcode: Widget 2 — Reactor ──────────────────────────────────────────
add_shortcode( 'reactor_widget', function () {
    ssd_init_shared_state();
    ob_start();
    include SSD_DIR . 'template-reactor.php';
    return ob_get_clean();
} );
