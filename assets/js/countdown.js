/**
 * Compte à rebours — logique front-end.
 *
 * Chaque instance ".jbc-countdown" porte sa configuration dans ses
 * attributs data-* (voir includes/class-jbc-shortcode.php), ce qui
 * permet d'avoir plusieurs compteurs différents sur une même page
 * (par exemple un par fiche produit) sans configuration JS séparée.
 */
(function () {
    'use strict';

    function pad( n ) {
        n = Math.max( 0, n );
        return String( n ).padStart( 2, '0' );
    }

    function computeEndTime( el ) {
        if ( el.getAttribute( 'data-mode' ) === 'date' ) {
            var t = new Date( el.getAttribute( 'data-end' ) ).getTime();
            return isNaN( t ) ? null : t;
        }

        var duration = parseInt( el.getAttribute( 'data-duration' ), 10 ) * 1000;
        var persist  = el.getAttribute( 'data-persist' ) === '1';
        var storageKey = 'jbc_end_' + el.id;

        if ( persist ) {
            var stored = null;
            try {
                stored = window.localStorage.getItem( storageKey );
            } catch ( e ) {
                stored = null;
            }
            if ( stored && parseInt( stored, 10 ) > Date.now() ) {
                return parseInt( stored, 10 );
            }
            var end = Date.now() + duration;
            try {
                window.localStorage.setItem( storageKey, end );
            } catch ( e ) { /* stockage indisponible : on continue sans persistance. */ }
            return end;
        }

        return Date.now() + duration;
    }

    function initCountdown( countdown ) {
        var endTime = computeEndTime( countdown );
        if ( ! endTime ) {
            return;
        }

        var loop        = countdown.getAttribute( 'data-loop' ) === '1';
        var duration     = parseInt( countdown.getAttribute( 'data-duration' ), 10 ) * 1000;
        var persist      = countdown.getAttribute( 'data-persist' ) === '1';
        var storageKey   = 'jbc_end_' + countdown.id;

        var daysEl    = countdown.querySelector( '[data-unit="days"]' );
        var hoursEl   = countdown.querySelector( '[data-unit="hours"]' );
        var minutesEl = countdown.querySelector( '[data-unit="minutes"]' );
        var secondsEl = countdown.querySelector( '[data-unit="seconds"]' );

        var intervalId;

        function tick() {
            var remaining = endTime - Date.now();

            if ( remaining <= 0 ) {
                if ( loop && duration > 0 ) {
                    endTime = Date.now() + duration;
                    if ( persist ) {
                        try {
                            window.localStorage.setItem( storageKey, endTime );
                        } catch ( e ) { /* ignore */ }
                    }
                    remaining = duration;
                } else {
                    countdown.classList.add( 'is-available' );
                    if ( intervalId ) {
                        clearInterval( intervalId );
                    }
                    return;
                }
            }

            var days    = Math.floor( remaining / 86400000 );
            var hours   = Math.floor( ( remaining % 86400000 ) / 3600000 );
            var minutes = Math.floor( ( remaining % 3600000 ) / 60000 );
            var seconds = Math.floor( ( remaining % 60000 ) / 1000 );

            if ( daysEl ) daysEl.textContent = pad( days );
            if ( hoursEl ) hoursEl.textContent = pad( hours );
            if ( minutesEl ) minutesEl.textContent = pad( minutes );
            if ( secondsEl ) secondsEl.textContent = pad( seconds );
        }

        tick();
        intervalId = window.setInterval( tick, 1000 );
    }

    document.addEventListener( 'DOMContentLoaded', function () {
        var nodes = document.querySelectorAll( '.jbc-countdown' );
        nodes.forEach( initCountdown );
    } );
})();
