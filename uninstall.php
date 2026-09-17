<?php
/**
 * Nettoyage lors de la désinstallation complète du plugin.
 *
 * Ce fichier est appelé automatiquement par WordPress uniquement
 * lorsque l'utilisateur clique sur "Supprimer" depuis l'écran
 * Extensions (pas lors d'une simple désactivation).
 *
 * @package MonCompteurBoutiquePerso
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

delete_option( 'jbc_countdown_settings' );
