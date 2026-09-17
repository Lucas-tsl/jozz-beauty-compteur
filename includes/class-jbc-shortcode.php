<?php
/**
 * Shortcode [compte_a_rebours].
 *
 * @package MonCompteurBoutiquePerso
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class JBC_Shortcode {

    protected static $instance_count = 0;

    public static function init() {
        add_shortcode( JBC_SHORTCODE, array( __CLASS__, 'render' ) );
    }

    /**
     * Rend le compteur. Les attributs du shortcode permettent de
     * surcharger ponctuellement les réglages globaux (pratique pour
     * un compteur différent par fiche produit, par exemple).
     *
     * @param array $atts
     * @return string
     */
    public static function render( $atts ) {
        self::$instance_count++;
        $s = jbc_get_settings();

        $atts = shortcode_atts(
            array(
                'mode'           => $s['mode'],
                'date'           => $s['end_date'],
                'jours'          => $s['days'],
                'heures'         => $s['hours'],
                'minutes'        => $s['minutes'],
                'secondes'       => $s['seconds'],
                'boucle'         => $s['loop'] ? 'oui' : 'non',
                'persistance'    => $s['persist'] ? 'oui' : 'non',
                'texte_dispo'    => $s['available_text'],
                'lien_dispo'     => $s['available_url'],
                'id'             => '',
            ),
            $atts,
            JBC_SHORTCODE
        );

        $mode = in_array( $atts['mode'], array( 'duration', 'date' ), true ) ? $atts['mode'] : 'duration';
        $id   = 'jbc-countdown-' . ( $atts['id'] !== '' ? sanitize_html_class( $atts['id'] ) : self::$instance_count );

        if ( 'date' === $mode ) {
            $data_duration = 0;
            $raw           = str_replace( 'T', ' ', $atts['date'] );
            $data_end      = '';
            if ( $raw ) {
                try {
                    $dt       = new DateTime( $raw, new DateTimeZone( JBC_TIMEZONE ) );
                    $data_end = $dt->format( 'c' );
                } catch ( Exception $e ) {
                    $data_end = '';
                }
            }
        } else {
            $days          = absint( $atts['jours'] );
            $hours         = absint( $atts['heures'] );
            $minutes       = absint( $atts['minutes'] );
            $seconds       = absint( $atts['secondes'] );
            $data_duration = ( $days * 86400 ) + ( $hours * 3600 ) + ( $minutes * 60 ) + $seconds;
            $data_end      = '';
        }

        $persist = ( 'oui' === strtolower( $atts['persistance'] ) ) ? '1' : '0';
        $loop    = ( 'oui' === strtolower( $atts['boucle'] ) ) ? '1' : '0';

        ob_start();
        ?>
        <div id="<?php echo esc_attr( $id ); ?>" class="jbc-countdown"
             aria-label="<?php echo esc_attr( $s['aria_label'] ); ?>" aria-live="polite"
             data-mode="<?php echo esc_attr( $mode ); ?>"
             data-end="<?php echo esc_attr( $data_end ); ?>"
             data-duration="<?php echo esc_attr( $data_duration ); ?>"
             data-persist="<?php echo esc_attr( $persist ); ?>"
             data-loop="<?php echo esc_attr( $loop ); ?>">

            <div class="jbc-countdown__unit">
                <span class="jbc-countdown__number" data-unit="days">00</span>
                <span class="jbc-countdown__label"><?php echo esc_html( $s['label_days'] ); ?></span>
            </div>
            <span class="jbc-countdown__divider" aria-hidden="true"></span>

            <div class="jbc-countdown__unit">
                <span class="jbc-countdown__number" data-unit="hours">00</span>
                <span class="jbc-countdown__label"><?php echo esc_html( $s['label_hours'] ); ?></span>
            </div>
            <span class="jbc-countdown__divider" aria-hidden="true"></span>

            <div class="jbc-countdown__unit">
                <span class="jbc-countdown__number" data-unit="minutes">00</span>
                <span class="jbc-countdown__label"><?php echo esc_html( $s['label_minutes'] ); ?></span>
            </div>
            <span class="jbc-countdown__divider" aria-hidden="true"></span>

            <div class="jbc-countdown__unit">
                <span class="jbc-countdown__number" data-unit="seconds">00</span>
                <span class="jbc-countdown__label"><?php echo esc_html( $s['label_seconds'] ); ?></span>
            </div>

            <?php if ( ! empty( $atts['lien_dispo'] ) ) : ?>
                <a class="jbc-countdown__available" href="<?php echo esc_url( $atts['lien_dispo'] ); ?>"><?php echo esc_html( $atts['texte_dispo'] ); ?></a>
            <?php else : ?>
                <span class="jbc-countdown__available"><?php echo esc_html( $atts['texte_dispo'] ); ?></span>
            <?php endif; ?>
        </div>
        <?php
        return ob_get_clean();
    }
}
