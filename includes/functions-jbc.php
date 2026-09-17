<?php
/**
 * Fonctions utilitaires du plugin.
 *
 * @package MonCompteurBoutiquePerso
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Valeurs par défaut des réglages.
 *
 * @return array
 */
function jbc_get_default_settings() {
    return array(
        // Mode.
        'mode'               => 'date', // 'duration' ou 'date'.
        'end_date'           => '',     // datetime-local, interprété avec le fuseau du site.
        'days'               => 3,
        'hours'              => 11,
        'minutes'            => 33,
        'seconds'            => 45,
        'persist'            => 1,
        'loop'               => 0,

        // Contenu.
        'aria_label'         => __( 'Compte à rebours', 'jozz-beauty-compteur' ),
        'label_days'         => __( 'JOURS', 'jozz-beauty-compteur' ),
        'label_hours'        => __( 'HEURES', 'jozz-beauty-compteur' ),
        'label_minutes'      => __( 'MINUTES', 'jozz-beauty-compteur' ),
        'label_seconds'      => __( 'SECONDES', 'jozz-beauty-compteur' ),
        'available_text'     => __( 'Disponible maintenant !', 'jozz-beauty-compteur' ),
        'available_url'      => '',

        // Couleurs.
        'bg_color'           => '#fcfbf6',
        'accent_color'       => '#ba0c2f',

        // Polices.
        'base_font_family'   => '"Helvetica Neue", Helvetica, Arial, sans-serif',
        'number_font_family' => 'Georgia, "Times New Roman", serif',

        // Tailles / espacements — desktop.
        'number_size'        => 56,
        'label_size'         => 9,
        'available_size'     => 34,
        'gap'                => 18,
        'padding_v'          => 18,
        'min_width'          => 64,
        'divider_height'     => 76,

        // Tailles / espacements — mobile (<= 600px).
        'number_size_m'      => 39,
        'label_size_m'       => 7,
        'available_size_m'   => 26,
        'gap_m'              => 9,
        'padding_v_m'        => 14,
        'min_width_m'        => 47,
        'divider_height_m'   => 57,
    );
}

/**
 * Lit les réglages enregistrés, fusionnés avec les valeurs par défaut
 * (garantit que toutes les clés existent même après une mise à jour
 * du plugin qui ajouterait de nouveaux réglages).
 *
 * @return array
 */
function jbc_get_settings() {
    $saved = get_option( JBC_OPTION_KEY, array() );
    if ( ! is_array( $saved ) ) {
        $saved = array();
    }
    return wp_parse_args( $saved, jbc_get_default_settings() );
}

/**
 * Échappement adapté à une valeur insérée dans du CSS (attribut style
 * ou bloc <style>/propriété custom).
 *
 * IMPORTANT : ne jamais utiliser esc_html() pour une valeur CSS comme
 * un font-family contenant des guillemets ("Helvetica Neue") : cela
 * les transforme en &quot;, ce qui invalide la déclaration CSS et la
 * fait ignorer silencieusement par le navigateur.
 *
 * On se contente ici de retirer ce qui pourrait casser hors du
 * contexte CSS (balises, fermeture de <style>).
 *
 * @param string $value Valeur brute.
 * @return string
 */
function jbc_esc_css( $value ) {
    $value = (string) $value;
    $value = str_replace( array( '</style', '<script', '</', '<', '>' ), '', $value );
    return $value;
}

/**
 * Capacité requise pour gérer les réglages du plugin.
 * Filtrable pour, par exemple, autoriser un rôle "shop_manager"
 * sur une boutique WooCommerce.
 *
 * @return string
 */
function jbc_capability() {
    return apply_filters( 'jbc_settings_capability', 'manage_options' );
}
