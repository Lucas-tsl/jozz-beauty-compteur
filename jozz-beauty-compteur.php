<?php
/**
 * Plugin Name:       Jozz Beauty – Compte à Rebours
 * Plugin URI:        https://github.com/Lucas-tsl/jozz-beauty-compteur
 * Description:       Compte à rebours configurable depuis le BO (mode durée ou date butoir), entièrement personnalisable (couleurs, polices, tailles, textes), calé sur l'heure de Paris. Insertion via le shortcode [compte_a_rebours].
 * Version:           3.1.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Jozz Beauty
 * Author URI:        https://votre-site.com
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       jozz-beauty-compteur
 * Domain Path:       /languages
 */

// Sécurité : accès direct interdit.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/* -----------------------------------------------------------
 * Constantes globales du plugin.
 * ----------------------------------------------------------- */
define( 'JBC_VERSION', '3.1.0' );
define( 'JBC_FILE', __FILE__ );
define( 'JBC_PATH', plugin_dir_path( __FILE__ ) );
define( 'JBC_URL', plugin_dir_url( __FILE__ ) );
define( 'JBC_BASENAME', plugin_basename( __FILE__ ) );
define( 'JBC_OPTION_KEY', 'jbc_countdown_settings' );
define( 'JBC_SHORTCODE', 'compte_a_rebours' );

/**
 * Fuseau horaire utilisé pour interpréter la date butoir, quel que
 * soit le réglage général du site WordPress. Fixé sur Paris pour que
 * le compteur reste correct même si le fuseau du site est mal réglé
 * ou change. Gère automatiquement l'heure d'été/hiver (CET/CEST).
 */
define( 'JBC_TIMEZONE', 'Europe/Paris' );

/**
 * Lien vers le guide d'utilisation destiné à l'équipe Digital
 * (documentation Notion), affiché dans l'écran de réglages du BO.
 */
define( 'JBC_DOC_URL', 'https://app.notion.com/p/Compteur-Guide-d-utilisation-quipe-Digital-3de29fb0a29c805694fff80c7f8ce19f' );

/* -----------------------------------------------------------
 * Chargement des classes.
 * ----------------------------------------------------------- */
require_once JBC_PATH . 'includes/functions-jbc.php';
require_once JBC_PATH . 'includes/class-jbc-compat.php';
require_once JBC_PATH . 'includes/class-jbc-assets.php';
require_once JBC_PATH . 'includes/class-jbc-settings.php';
require_once JBC_PATH . 'includes/class-jbc-shortcode.php';
require_once JBC_PATH . 'includes/class-jbc-plugin.php';

/* -----------------------------------------------------------
 * Démarrage du plugin.
 * ----------------------------------------------------------- */
add_action( 'plugins_loaded', array( 'JBC_Plugin', 'instance' ) );

/* -----------------------------------------------------------
 * Activation : initialise les réglages par défaut s'ils
 * n'existent pas encore. Si d'anciens réglages existent sous
 * l'ancien nom du plugin (mon-compteur-boutique-perso), ils
 * sont automatiquement repris pour ne rien perdre lors du
 * renommage du plugin.
 * ----------------------------------------------------------- */
register_activation_hook( __FILE__, function () {
    if ( false !== get_option( JBC_OPTION_KEY, false ) ) {
        return; // Déjà configuré, rien à faire.
    }

    $legacy = get_option( 'mcbp_countdown_settings', false );
    if ( is_array( $legacy ) ) {
        add_option( JBC_OPTION_KEY, wp_parse_args( $legacy, jbc_get_default_settings() ) );
        return;
    }

    add_option( JBC_OPTION_KEY, jbc_get_default_settings() );
} );
