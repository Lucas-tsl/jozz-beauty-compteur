<?php
/**
 * Classe principale : point d'entrée unique qui initialise
 * les autres composants du plugin.
 *
 * @package MonCompteurBoutiquePerso
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class JBC_Plugin {

    protected static $instance = null;

    public static function instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
            self::$instance->boot();
        }
        return self::$instance;
    }

    protected function boot() {
        load_plugin_textdomain( 'jozz-beauty-compteur', false, dirname( JBC_BASENAME ) . '/languages' );

        JBC_Compat::init();
        JBC_Assets::init();
        JBC_Settings::init();
        JBC_Shortcode::init();
    }

    // Empêche le clonage et la désérialisation de l'instance unique.
    private function __clone() {}
    public function __wakeup() {
        throw new Exception( 'Cannot unserialize a singleton.' );
    }
}
