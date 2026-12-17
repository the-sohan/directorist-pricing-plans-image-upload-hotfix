<?php
/**
 * Plugin Name: Directorist Image Upload and FAQ Hotfix
 * Description: Restores Pricing Plans image uploads, displays plan image limits, and preserves FAQ drag-and-drop on Directorist listing forms.
 * Version: 1.2.0
 * Requires PHP: 7.4
 * License: GPL-3.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 */

namespace Directorist_Pricing_Plans_Image_Upload_Hotfix;

use Directorist\Fields\Fields;
use Directorist\Fields\Image_Upload_Field;
use Directorist\Rest_Api\Controllers\Version1\Temporary_Media_Upload_Controller;
use DirectoristPricingPlan\App\Providers\FormFields;
use WP_REST_Request;

defined( 'ABSPATH' ) || exit;

add_filter( 'rest_endpoints', __NAMESPACE__ . '\\wrap_temporary_image_upload' );
add_filter( 'directorist_submission_form_fields', __NAMESPACE__ . '\\apply_plan_gallery_limit', 20, 2 );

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

function apply_plan_gallery_limit( array $form_fields, array $context ): array {
    if ( 'listing_submission_form' !== ( $context['type'] ?? '' ) || empty( $form_fields['fields'] ) ) {
        return $form_fields;
    }

    if ( ! function_exists( 'directorist_pricing_plans_singleton' ) || ! method_exists( FormFields::class, 'get_image_upload_feature' ) ) {
        return $form_fields;
    }

    $listing_id = absint( $context['listing_id'] ?? get_query_var( 'atbdp_listing_id' ) );
    if ( ! $listing_id && isset( $_GET['edit'] ) && is_scalar( $_GET['edit'] ) ) {
        $listing_id = absint( wp_unslash( $_GET['edit'] ) );
    }

    $plan_id = isset( $_GET['plan_id'] ) && is_scalar( $_GET['plan_id'] ) ? absint( wp_unslash( $_GET['plan_id'] ) ) : 0;
    $provider = directorist_pricing_plans_singleton( FormFields::class );
    $feature  = $provider->get_image_upload_feature(
        array(
            'listing_id'   => $listing_id,
            'directory_id' => absint( $context['directory_type_id'] ?? 0 ),
            'plan_id'      => $plan_id,
        )
    );

    if ( ! $feature || empty( $feature->is_enabled ) ) {
        return $form_fields;
    }

    $unlimited = ! empty( $feature->data['is_unlimited'] );
    if ( ! $unlimited && ! isset( $feature->data['limit'] ) ) {
        return $form_fields;
    }

    $limit = $unlimited ? 0 : absint( $feature->data['limit'] );
    foreach ( $form_fields['fields'] as $key => $field ) {
        if ( 'listing_img' !== ( $field['field_key'] ?? '' ) ) {
            continue;
        }

        if ( $unlimited || $limit > 0 ) {
            // Older theme templates read these field settings directly.
            $form_fields['fields'][ $key ]['max']             = $limit;
            $form_fields['fields'][ $key ]['max_image_limit'] = $limit;
            $form_fields['fields'][ $key ]['unlimited']       = $unlimited;
            break;
        }

        unset( $form_fields['fields'][ $key ] );
        foreach ( $form_fields['groups'] ?? array() as $group_key => $group ) {
            if ( isset( $group['fields'] ) && is_array( $group['fields'] ) ) {
                $form_fields['groups'][ $group_key ]['fields'] = array_diff( $group['fields'], array( $key ) );
            }
        }
        break;
    }

    return $form_fields;
}
