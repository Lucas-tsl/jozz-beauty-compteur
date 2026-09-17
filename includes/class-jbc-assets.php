<?php
/**
 * Gestion des CSS/JS front-end.
 *
 * Les règles structurelles vivent dans des fichiers .css/.js externes
 * (mis en cache par le navigateur), et seules les valeurs réglées
 * dans le BO (couleurs, tailles, textes) sont injectées dynamiquement
 * via des variables CSS personnalisées (custom properties).
 *
 * @package MonCompteurBoutiquePerso
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class JBC_Assets {

    const STYLE_HANDLE  = 'jbc-countdown';
    const SCRIPT_HANDLE = 'jbc-countdown';

    public static function init() {
        add_action( 'wp_enqueue_scripts', array( __CLASS__, 'register' ) );
    }

    /**
     * Enregistre et charge le CSS/JS du compteur, avec les variables
     * dynamiques issues des réglages du BO.
     */
    public static function register() {
        $version = JBC_VERSION;

        wp_register_style( self::STYLE_HANDLE, JBC_URL . 'assets/css/countdown.css', array(), $version );
        wp_register_script( self::SCRIPT_HANDLE, JBC_URL . 'assets/js/countdown.js', array(), $version, true );

        wp_enqueue_style( self::STYLE_HANDLE );
        wp_enqueue_script( self::SCRIPT_HANDLE );

        wp_add_inline_style( self::STYLE_HANDLE, self::build_inline_css( jbc_get_settings() ) );
    }

    /**
     * Construit le bloc de variables CSS personnalisées à partir des
     * réglages enregistrés.
     *
     * @param array $s Réglages.
     * @return string
     */
    protected static function build_inline_css( array $s ) {
        $map = array(
            '--jbc-bg'              => $s['bg_color'],
            '--jbc-accent'          => $s['accent_color'],
            '--jbc-base-font'       => $s['base_font_family'],
            '--jbc-number-font'     => $s['number_font_family'],
            '--jbc-number-size'     => $s['number_size'] . 'px',
            '--jbc-label-size'      => $s['label_size'] . 'px',
            '--jbc-available-size'  => $s['available_size'] . 'px',
            '--jbc-gap'             => $s['gap'] . 'px',
            '--jbc-padding-v'       => $s['padding_v'] . 'px',
            '--jbc-min-width'       => $s['min_width'] . 'px',
            '--jbc-divider-height'  => $s['divider_height'] . 'px',
            '--jbc-number-size-m'   => $s['number_size_m'] . 'px',
            '--jbc-label-size-m'    => $s['label_size_m'] . 'px',
            '--jbc-available-size-m'=> $s['available_size_m'] . 'px',
            '--jbc-gap-m'           => $s['gap_m'] . 'px',
            '--jbc-padding-v-m'     => $s['padding_v_m'] . 'px',
            '--jbc-min-width-m'     => $s['min_width_m'] . 'px',
            '--jbc-divider-height-m'=> $s['divider_height_m'] . 'px',
        );

        $css = ':root{';
        foreach ( $map as $prop => $value ) {
            $css .= $prop . ':' . jbc_esc_css( $value ) . ';';
        }
        $css .= '}';

        return $css;
    }
}
