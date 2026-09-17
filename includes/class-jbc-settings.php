<?php
/**
 * Page de réglages dans le BO WordPress.
 *
 * @package MonCompteurBoutiquePerso
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class JBC_Settings {

    const PAGE_SLUG = 'jbc-countdown';

    public static function init() {
        add_action( 'admin_menu', array( __CLASS__, 'add_menu' ) );
        add_action( 'admin_init', array( __CLASS__, 'register' ) );
        add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_admin_assets' ) );
        add_filter( 'plugin_action_links_' . JBC_BASENAME, array( __CLASS__, 'settings_link' ) );
    }

    public static function add_menu() {
        add_options_page(
            __( 'Compte à rebours', 'jozz-beauty-compteur' ),
            __( 'Compte à rebours', 'jozz-beauty-compteur' ),
            jbc_capability(),
            self::PAGE_SLUG,
            array( __CLASS__, 'render_page' )
        );
    }

    public static function settings_link( $links ) {
        $url = admin_url( 'options-general.php?page=' . self::PAGE_SLUG );
        array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Réglages', 'jozz-beauty-compteur' ) . '</a>' );
        return $links;
    }

    public static function register() {
        register_setting( 'jbc_settings_group', JBC_OPTION_KEY, array( __CLASS__, 'sanitize' ) );
    }

    public static function sanitize( $input ) {
        $d   = jbc_get_default_settings();
        $out = array();

        $out['mode']     = in_array( $input['mode'] ?? '', array( 'duration', 'date' ), true ) ? $input['mode'] : $d['mode'];
        $out['end_date'] = sanitize_text_field( $input['end_date'] ?? $d['end_date'] );
        $out['days']     = absint( $input['days'] ?? 0 );
        $out['hours']    = min( 23, absint( $input['hours'] ?? 0 ) );
        $out['minutes']  = min( 59, absint( $input['minutes'] ?? 0 ) );
        $out['seconds']  = min( 59, absint( $input['seconds'] ?? 0 ) );
        $out['persist']  = ! empty( $input['persist'] ) ? 1 : 0;
        $out['loop']     = ! empty( $input['loop'] ) ? 1 : 0;

        $out['aria_label']     = sanitize_text_field( $input['aria_label'] ?? $d['aria_label'] );
        $out['label_days']     = sanitize_text_field( $input['label_days'] ?? $d['label_days'] );
        $out['label_hours']    = sanitize_text_field( $input['label_hours'] ?? $d['label_hours'] );
        $out['label_minutes']  = sanitize_text_field( $input['label_minutes'] ?? $d['label_minutes'] );
        $out['label_seconds']  = sanitize_text_field( $input['label_seconds'] ?? $d['label_seconds'] );
        $out['available_text'] = sanitize_text_field( $input['available_text'] ?? $d['available_text'] );
        $out['available_url']  = esc_url_raw( $input['available_url'] ?? $d['available_url'] );

        $out['bg_color']     = sanitize_hex_color( $input['bg_color'] ?? $d['bg_color'] ) ?: $d['bg_color'];
        $out['accent_color'] = sanitize_hex_color( $input['accent_color'] ?? $d['accent_color'] ) ?: $d['accent_color'];

        $out['base_font_family']   = sanitize_text_field( $input['base_font_family'] ?? $d['base_font_family'] );
        $out['number_font_family'] = sanitize_text_field( $input['number_font_family'] ?? $d['number_font_family'] );

        $numeric_fields = array(
            'number_size', 'label_size', 'available_size', 'gap', 'padding_v', 'min_width', 'divider_height',
            'number_size_m', 'label_size_m', 'available_size_m', 'gap_m', 'padding_v_m', 'min_width_m', 'divider_height_m',
        );
        foreach ( $numeric_fields as $key ) {
            $out[ $key ] = absint( $input[ $key ] ?? $d[ $key ] );
        }

        return $out;
    }

    public static function enqueue_admin_assets( $hook ) {
        if ( 'settings_page_' . self::PAGE_SLUG !== $hook ) {
            return;
        }
        wp_enqueue_style( 'wp-color-picker' );
        wp_enqueue_script( 'wp-color-picker' );
        wp_add_inline_script( 'wp-color-picker', "jQuery(function($){ $('.jbc-color-field').wpColorPicker(); });" );
        wp_add_inline_script( 'wp-color-picker', "function jbcToggleMode(){var d=document.querySelector('input[name=\"" . esc_js( JBC_OPTION_KEY ) . "[mode]\"][value=\"date\"]').checked;document.getElementById('jbc-mode-date').style.display=d?'':'none';document.getElementById('jbc-mode-duration').style.display=d?'none':'';}" );
    }

    public static function render_page() {
        if ( ! current_user_can( jbc_capability() ) ) {
            return;
        }
        $s = jbc_get_settings();
        $k = JBC_OPTION_KEY;
        ?>
        <div class="wrap">
            <h1><?php esc_html_e( 'Jozz Beauty — Réglages du compte à rebours', 'jozz-beauty-compteur' ); ?></h1>

            <div class="notice notice-info" style="padding:10px 12px;">
                <p style="margin:0;">
                    📘 <a href="<?php echo esc_url( JBC_DOC_URL ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Documentation (Notion)', 'jozz-beauty-compteur' ); ?></a>
                </p>
            </div>

            <p><?php
                printf(
                    /* translators: %s: shortcode */
                    esc_html__( 'Shortcode à insérer : %s', 'jozz-beauty-compteur' ),
                    '<code>[' . esc_html( JBC_SHORTCODE ) . ']</code>'
                );
            ?></p>

            <form method="post" action="options.php">
                <?php settings_fields( 'jbc_settings_group' ); ?>

                <h2 class="title"><?php esc_html_e( 'Mode', 'jozz-beauty-compteur' ); ?></h2>
                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row"><?php esc_html_e( 'Type', 'jozz-beauty-compteur' ); ?></th>
                        <td>
                            <label style="margin-right:20px;">
                                <input type="radio" name="<?php echo esc_attr( $k ); ?>[mode]" value="date" <?php checked( $s['mode'], 'date' ); ?> onclick="jbcToggleMode()">
                                <?php esc_html_e( 'Date butoir fixe', 'jozz-beauty-compteur' ); ?>
                            </label>
                            <label>
                                <input type="radio" name="<?php echo esc_attr( $k ); ?>[mode]" value="duration" <?php checked( $s['mode'], 'duration' ); ?> onclick="jbcToggleMode()">
                                <?php esc_html_e( 'Durée (jours / heures / minutes / secondes)', 'jozz-beauty-compteur' ); ?>
                            </label>
                        </td>
                    </tr>
                </table>

                <div id="jbc-mode-date" style="<?php echo 'date' === $s['mode'] ? '' : 'display:none;'; ?>">
                    <table class="form-table" role="presentation">
                        <tr>
                            <th scope="row"><?php esc_html_e( 'Date et heure de fin', 'jozz-beauty-compteur' ); ?></th>
                            <td>
                                <input type="datetime-local" name="<?php echo esc_attr( $k ); ?>[end_date]" value="<?php echo esc_attr( $s['end_date'] ); ?>">
                                <p class="description"><?php esc_html_e( 'Heure de Paris (fuseau fixe, indépendant des réglages du site — gère automatiquement l\'heure d\'été/hiver).', 'jozz-beauty-compteur' ); ?></p>
                            </td>
                        </tr>
                    </table>
                </div>

                <div id="jbc-mode-duration" style="<?php echo 'duration' === $s['mode'] ? '' : 'display:none;'; ?>">
                    <table class="form-table" role="presentation">
                        <tr>
                            <th scope="row"><?php esc_html_e( 'Durée', 'jozz-beauty-compteur' ); ?></th>
                            <td>
                                <?php esc_html_e( 'Jours', 'jozz-beauty-compteur' ); ?>
                                <input type="number" min="0" name="<?php echo esc_attr( $k ); ?>[days]" value="<?php echo esc_attr( $s['days'] ); ?>" class="small-text" style="margin-right:10px;">
                                <?php esc_html_e( 'Heures', 'jozz-beauty-compteur' ); ?>
                                <input type="number" min="0" max="23" name="<?php echo esc_attr( $k ); ?>[hours]" value="<?php echo esc_attr( $s['hours'] ); ?>" class="small-text" style="margin-right:10px;">
                                <?php esc_html_e( 'Minutes', 'jozz-beauty-compteur' ); ?>
                                <input type="number" min="0" max="59" name="<?php echo esc_attr( $k ); ?>[minutes]" value="<?php echo esc_attr( $s['minutes'] ); ?>" class="small-text" style="margin-right:10px;">
                                <?php esc_html_e( 'Secondes', 'jozz-beauty-compteur' ); ?>
                                <input type="number" min="0" max="59" name="<?php echo esc_attr( $k ); ?>[seconds]" value="<?php echo esc_attr( $s['seconds'] ); ?>" class="small-text">
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><?php esc_html_e( 'Persistance', 'jozz-beauty-compteur' ); ?></th>
                            <td><label><input type="checkbox" name="<?php echo esc_attr( $k ); ?>[persist]" value="1" <?php checked( $s['persist'], 1 ); ?>> <?php esc_html_e( 'Ne pas redémarrer à chaque rechargement (mémorisé par visiteur)', 'jozz-beauty-compteur' ); ?></label></td>
                        </tr>
                        <tr>
                            <th scope="row"><?php esc_html_e( 'Boucle', 'jozz-beauty-compteur' ); ?></th>
                            <td><label><input type="checkbox" name="<?php echo esc_attr( $k ); ?>[loop]" value="1" <?php checked( $s['loop'], 1 ); ?>> <?php esc_html_e( 'Redémarrer automatiquement à zéro', 'jozz-beauty-compteur' ); ?></label></td>
                        </tr>
                    </table>
                </div>

                <h2 class="title"><?php esc_html_e( 'Contenu', 'jozz-beauty-compteur' ); ?></h2>
                <table class="form-table" role="presentation">
                    <tr><th scope="row"><?php esc_html_e( 'Libellé accessibilité (aria-label)', 'jozz-beauty-compteur' ); ?></th><td><input type="text" name="<?php echo esc_attr( $k ); ?>[aria_label]" value="<?php echo esc_attr( $s['aria_label'] ); ?>" class="regular-text"></td></tr>
                    <tr>
                        <th scope="row"><?php esc_html_e( 'Libellés des unités', 'jozz-beauty-compteur' ); ?></th>
                        <td>
                            <?php esc_html_e( 'Jours', 'jozz-beauty-compteur' ); ?> <input type="text" name="<?php echo esc_attr( $k ); ?>[label_days]" value="<?php echo esc_attr( $s['label_days'] ); ?>" class="small-text" style="margin-right:10px;">
                            <?php esc_html_e( 'Heures', 'jozz-beauty-compteur' ); ?> <input type="text" name="<?php echo esc_attr( $k ); ?>[label_hours]" value="<?php echo esc_attr( $s['label_hours'] ); ?>" class="small-text" style="margin-right:10px;">
                            <?php esc_html_e( 'Minutes', 'jozz-beauty-compteur' ); ?> <input type="text" name="<?php echo esc_attr( $k ); ?>[label_minutes]" value="<?php echo esc_attr( $s['label_minutes'] ); ?>" class="small-text" style="margin-right:10px;">
                            <?php esc_html_e( 'Secondes', 'jozz-beauty-compteur' ); ?> <input type="text" name="<?php echo esc_attr( $k ); ?>[label_seconds]" value="<?php echo esc_attr( $s['label_seconds'] ); ?>" class="small-text">
                        </td>
                    </tr>
                    <tr><th scope="row"><?php esc_html_e( 'Texte affiché une fois terminé', 'jozz-beauty-compteur' ); ?></th><td><input type="text" name="<?php echo esc_attr( $k ); ?>[available_text]" value="<?php echo esc_attr( $s['available_text'] ); ?>" class="regular-text"></td></tr>
                    <tr><th scope="row"><?php esc_html_e( 'Lien de ce texte (URL, optionnel)', 'jozz-beauty-compteur' ); ?></th><td><input type="text" name="<?php echo esc_attr( $k ); ?>[available_url]" value="<?php echo esc_attr( $s['available_url'] ); ?>" class="regular-text" placeholder="https://"></td></tr>
                </table>

                <h2 class="title"><?php esc_html_e( 'Couleurs', 'jozz-beauty-compteur' ); ?></h2>
                <table class="form-table" role="presentation">
                    <tr><th scope="row"><?php esc_html_e( 'Couleur de fond', 'jozz-beauty-compteur' ); ?></th><td><input type="text" class="jbc-color-field" name="<?php echo esc_attr( $k ); ?>[bg_color]" value="<?php echo esc_attr( $s['bg_color'] ); ?>"></td></tr>
                    <tr><th scope="row"><?php esc_html_e( 'Couleur du texte', 'jozz-beauty-compteur' ); ?></th><td><input type="text" class="jbc-color-field" name="<?php echo esc_attr( $k ); ?>[accent_color]" value="<?php echo esc_attr( $s['accent_color'] ); ?>"></td></tr>
                </table>

                <h2 class="title"><?php esc_html_e( 'Polices', 'jozz-beauty-compteur' ); ?></h2>
                <table class="form-table" role="presentation">
                    <tr><th scope="row"><?php esc_html_e( 'Police des libellés', 'jozz-beauty-compteur' ); ?></th><td><input type="text" name="<?php echo esc_attr( $k ); ?>[base_font_family]" value="<?php echo esc_attr( $s['base_font_family'] ); ?>" class="regular-text"></td></tr>
                    <tr><th scope="row"><?php esc_html_e( 'Police des chiffres et du lien final', 'jozz-beauty-compteur' ); ?></th><td><input type="text" name="<?php echo esc_attr( $k ); ?>[number_font_family]" value="<?php echo esc_attr( $s['number_font_family'] ); ?>" class="regular-text"></td></tr>
                </table>

                <h2 class="title"><?php esc_html_e( 'Tailles & espacements — Desktop', 'jozz-beauty-compteur' ); ?></h2>
                <table class="form-table" role="presentation">
                    <?php self::size_row( $k, 'number_size', $s, __( 'Taille des chiffres (px)', 'jozz-beauty-compteur' ) ); ?>
                    <?php self::size_row( $k, 'label_size', $s, __( 'Taille des libellés (px)', 'jozz-beauty-compteur' ) ); ?>
                    <?php self::size_row( $k, 'available_size', $s, __( 'Taille du texte final (px)', 'jozz-beauty-compteur' ) ); ?>
                    <?php self::size_row( $k, 'gap', $s, __( 'Espace entre les blocs (px)', 'jozz-beauty-compteur' ) ); ?>
                    <?php self::size_row( $k, 'padding_v', $s, __( 'Padding vertical (px)', 'jozz-beauty-compteur' ) ); ?>
                    <?php self::size_row( $k, 'min_width', $s, __( 'Largeur mini. par bloc (px)', 'jozz-beauty-compteur' ) ); ?>
                    <?php self::size_row( $k, 'divider_height', $s, __( 'Hauteur des séparateurs (px)', 'jozz-beauty-compteur' ) ); ?>
                </table>

                <h2 class="title"><?php esc_html_e( 'Tailles & espacements — Mobile (≤ 600px)', 'jozz-beauty-compteur' ); ?></h2>
                <table class="form-table" role="presentation">
                    <?php self::size_row( $k, 'number_size_m', $s, __( 'Taille des chiffres (px)', 'jozz-beauty-compteur' ) ); ?>
                    <?php self::size_row( $k, 'label_size_m', $s, __( 'Taille des libellés (px)', 'jozz-beauty-compteur' ) ); ?>
                    <?php self::size_row( $k, 'available_size_m', $s, __( 'Taille du texte final (px)', 'jozz-beauty-compteur' ) ); ?>
                    <?php self::size_row( $k, 'gap_m', $s, __( 'Espace entre les blocs (px)', 'jozz-beauty-compteur' ) ); ?>
                    <?php self::size_row( $k, 'padding_v_m', $s, __( 'Padding vertical (px)', 'jozz-beauty-compteur' ) ); ?>
                    <?php self::size_row( $k, 'min_width_m', $s, __( 'Largeur mini. par bloc (px)', 'jozz-beauty-compteur' ) ); ?>
                    <?php self::size_row( $k, 'divider_height_m', $s, __( 'Hauteur des séparateurs (px)', 'jozz-beauty-compteur' ) ); ?>
                </table>

                <?php submit_button( __( 'Enregistrer les réglages', 'jozz-beauty-compteur' ) ); ?>
            </form>

            <h2><?php esc_html_e( 'Aperçu', 'jozz-beauty-compteur' ); ?></h2>
            <?php echo do_shortcode( '[' . JBC_SHORTCODE . ']' ); ?>

            <h2><?php esc_html_e( 'Utilisation avancée', 'jozz-beauty-compteur' ); ?></h2>
            <p><?php esc_html_e( 'Vous pouvez surcharger les réglages ci-dessus directement dans un shortcode, utile pour un compteur spécifique à une fiche produit :', 'jozz-beauty-compteur' ); ?></p>
            <p><code>[compte_a_rebours mode="date" date="2026-12-31 23:59:59"]</code></p>
            <p><code>[compte_a_rebours mode="duration" jours="1" heures="0" minutes="30" secondes="0" boucle="oui"]</code></p>
        </div>
        <?php
    }

    protected static function size_row( $k, $field, $s, $label ) {
        ?>
        <tr>
            <th scope="row"><?php echo esc_html( $label ); ?></th>
            <td><input type="number" name="<?php echo esc_attr( $k ); ?>[<?php echo esc_attr( $field ); ?>]" value="<?php echo esc_attr( $s[ $field ] ); ?>" class="small-text"></td>
        </tr>
        <?php
    }
}
