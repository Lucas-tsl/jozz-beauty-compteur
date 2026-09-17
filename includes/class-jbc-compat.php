<?php
/**
 * Sécurité anti-conflit de mise à jour.
 *
 * Ce plugin est privé (usage interne / repo GitHub perso). Il ne doit
 * jamais être confondu avec un plugin tiers publié sur le répertoire
 * WordPress.org qui porterait un nom de fichier proche : cela pourrait
 * déclencher une fausse notification de mise à jour et, en cas de clic,
 * écraser ce plugin par un autre.
 *
 * @package MonCompteurBoutiquePerso
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class JBC_Compat {

    public static function init() {
        add_filter( 'site_transient_update_plugins', array( __CLASS__, 'strip_update_notice' ) );
        add_filter( 'plugins_api', array( __CLASS__, 'block_plugins_api' ), 10, 3 );
    }

    /**
     * Retire toute entrée de mise à jour qui viserait ce plugin.
     *
     * @param mixed $transient
     * @return mixed
     */
    public static function strip_update_notice( $transient ) {
        if ( is_object( $transient ) && isset( $transient->response[ JBC_BASENAME ] ) ) {
            unset( $transient->response[ JBC_BASENAME ] );
        }
        return $transient;
    }

    /**
     * Empêche toute requête "plugin_information" de récupérer des
     * données publiques pour le slug de ce plugin.
     *
     * @param mixed  $result
     * @param string $action
     * @param object $args
     * @return mixed
     */
    public static function block_plugins_api( $result, $action, $args ) {
        $slug = dirname( JBC_BASENAME );
        if ( 'plugin_information' === $action && isset( $args->slug ) && $args->slug === $slug ) {
            return new WP_Error( 'plugin_private', __( 'Ce plugin est privé : aucune information publique disponible.', 'jozz-beauty-compteur' ) );
        }
        return $result;
    }
}
