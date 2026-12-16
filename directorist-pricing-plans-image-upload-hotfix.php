<?php
/**
 * Plugin Name: Directorist Image Upload and FAQ Hotfix
 * Description: Restores Pricing Plans image uploads and FAQ drag-and-drop on Directorist listing forms.
 * Version: 1.1.0
 * Requires PHP: 7.4
 * License: GPL-3.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 */

namespace Directorist_Pricing_Plans_Image_Upload_Hotfix;

use Directorist\Fields\Fields;
use Directorist\Fields\Image_Upload_Field;
use Directorist\Rest_Api\Controllers\Version1\Temporary_Media_Upload_Controller;
use WP_REST_Request;

defined( 'ABSPATH' ) || exit;

add_filter( 'rest_endpoints', __NAMESPACE__ . '\\wrap_temporary_image_upload' );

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
            '1.1.0',
            true
        );

        wp_enqueue_style(
            'directorist-faq-sort-hotfix',
            plugins_url( 'faq-sort.css', __FILE__ ),
            array(),
            '1.1.0'
        );
    },
    100
);

function wrap_temporary_image_upload( array $routes ): array {
    $route = '/directorist/v1/temp-media-upload';

    foreach ( $routes[ $route ] ?? [] as $index => $handler ) {
        $callback = $handler['callback'] ?? null;

        if ( ! is_array( $callback ) || ! ( $callback[0] instanceof Temporary_Media_Upload_Controller ) || 'create_item' !== $callback[1] ) {
            continue;
        }

        $routes[ $route ][ $index ]['callback'] = static function ( WP_REST_Request $request ) use ( $callback ) {
            if ( 'POST' !== $request->get_method() || 'listing_img' !== $request->get_param( 'field' ) ) {
                return $callback( $request );
            }

            $filter = __NAMESPACE__ . '\\use_core_image_type_for_upload';
            add_filter( 'directorist_listing_form_fields_class_map', $filter, PHP_INT_MAX );

            try {
                return $callback( $request );
            } finally {
                remove_filter( 'directorist_listing_form_fields_class_map', $filter, PHP_INT_MAX );
            }
        };
    }

    return $routes;
}

function use_core_image_type_for_upload( array $map ): array {
    $pricing_type = 'pricing_plan_image_upload';

    if ( ( $map['image_upload'] ?? '' ) === $pricing_type && Fields::get( $pricing_type ) instanceof Image_Upload_Field ) {
        // The temporary upload controller checks the resolved type before processing the file.
        $map['image_upload'] = 'image_upload';
    }

    return $map;
}
