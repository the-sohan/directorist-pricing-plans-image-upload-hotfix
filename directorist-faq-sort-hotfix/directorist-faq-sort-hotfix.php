<?php
/**
 * Plugin Name: Directorist FAQ Drag-and-Drop Hotfix
 * Description: Restores FAQ reordering on Directorist frontend listing forms when there is no TinyMCE editor.
 * Version: 1.0.0
 * License: GPL-3.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 */

namespace Directorist_FAQ_Sort_Hotfix;

defined( 'ABSPATH' ) || exit;

add_action(
    'wp_enqueue_scripts',
    static function () {
        if ( ! wp_script_is( 'listing_faqs', 'enqueued' ) ) {
            return;
        }

        wp_enqueue_script(
            'directorist-faq-sort-hotfix',
            plugins_url( 'faq-sort.js', __FILE__ ),
            array( 'listing_faqs' ),
            '1.0.0',
            true
        );

        wp_enqueue_style(
            'directorist-faq-sort-hotfix',
            plugins_url( 'faq-sort.css', __FILE__ ),
            array(),
            '1.0.0'
        );
    },
    100
);
