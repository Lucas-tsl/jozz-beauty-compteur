=== Jozz Beauty – Compte à Rebours ===
Contributors: votre-pseudo
Tags: countdown, compte a rebours, shortcode, ecommerce
Requires at least: 5.8
Tested up to: 6.6
Requires PHP: 7.4
Stable tag: 3.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Compte à rebours configurable depuis le BO (durée ou date butoir), inséré via un shortcode, avec couleurs/polices/tailles personnalisables.

== Description ==

Ce plugin ajoute un compte à rebours (jours / heures / minutes / secondes) entièrement configurable depuis **Réglages → Compte à rebours** :

* Mode "durée" (ex : 3 jours 11 heures 33 minutes) ou mode "date butoir" fixe.
* Persistance par visiteur (le compte ne redémarre pas à chaque rechargement) et option de boucle.
* Couleurs, polices, tailles et espacements réglables (desktop et mobile).
* Texte et lien personnalisables, affichés une fois le compte à zéro.
* Shortcode `[compte_a_rebours]`, avec possibilité de surcharger les réglages par instance — pratique pour un compte à rebours différent par fiche produit sur une boutique e-commerce.

== Installation ==

1. Copier le dossier du plugin dans `wp-content/plugins/`.
2. Activer le plugin depuis l'écran Extensions.
3. Configurer les réglages depuis Réglages → Compte à rebours.
4. Insérer `[compte_a_rebours]` dans une page, un article ou un widget HTML.

== Utilisation avancée ==

Surcharge des réglages globaux directement dans le shortcode :

`[compte_a_rebours mode="date" date="2026-12-31 23:59:59"]`

`[compte_a_rebours mode="duration" jours="1" heures="0" minutes="30" secondes="0" boucle="oui"]`

== Changelog ==

= 3.0.0 =
* Réécriture complète en architecture orientée objet (classes séparées, CSS/JS externalisés et mis en cache).
* Ajout d'un fichier uninstall.php pour un nettoyage propre.
* Correction d'un bug d'échappement qui invalidait les polices personnalisées.
* Protection contre les faux conflits de mise à jour avec d'autres plugins.

= 2.x =
* Version interne, reproduisant un design existant avec réglages en BO.

= 1.0.0 =
* Version initiale.
