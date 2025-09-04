<?php
/**
 * QR Code generator class.
 *
 * @package Invitation_Manager_Pro
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * IMPRO_QR_Generator class.
 */
class IMPRO_QR_Generator {

    /**
     * Generate QR code for invitation.
     *
     * @param string $token Invitation token.
     * @param array  $args  QR code arguments.
     * @return string|false QR code image URL on success, false on failure.
     */
    public function generate_invitation_qr( $token, $args = array() ) {
        $defaults = array(
            'size'   => 200,
            'margin' => 10,
            'format' => 'png'
        );

        $args = wp_parse_args( $args, $defaults );
        
        // Create invitation URL
        $invitation_url = home_url( '/invitation/' . $token );
        
        return $this->generate_qr_code( $invitation_url, $args );
    }

    /**
     * Generate QR code for event.
     *
     * @param int   $event_id Event ID.
     * @param array $args     QR code arguments.
     * @return string|false QR code image URL on success, false on failure.
     */
    public function generate_event_qr( $event_id, $args = array() ) {
        $defaults = array(
            'size'   => 200,
            'margin' => 10,
            'format' => 'png'
        );

        $args = wp_parse_args( $args, $defaults );
        
        // Create event URL
        $event_url = home_url( '/event/' . $event_id );
        
        return $this->generate_qr_code( $event_url, $args );
    }

    /**
     * Generate QR code for custom data.
     *
     * @param string $data QR code data.
     * @param array  $args QR code arguments.
     * @return string|false QR code image URL on success, false on failure.
     */
    public function generate_qr_code( $data, $args = array() ) {
        $defaults = array(
            'size'   => 200,
            'margin' => 10,
            'format' => 'png'
        );

        $args = wp_parse_args( $args, $defaults );
        
        // Use Google Charts API as fallback
        return $this->generate_qr_with_google_charts( $data, $args );
    }

    /**
     * Generate QR code using Google Charts API.
     *
     * @param string $data QR code data.
     * @param array  $args QR code arguments.
     * @return string QR code image URL.
     */
    private function generate_qr_with_google_charts( $data, $args ) {
        $base_url = 'https://chart.googleapis.com/chart';
        
        $params = array(
            'chs'  => $args['size'] . 'x' . $args['size'],
            'cht'  => 'qr',
            'chl'  => urlencode( $data ),
            'choe' => 'UTF-8',
            'chld' => 'L|' . $args['margin']
        );
        
        return $base_url . '?' . http_build_query( $params );
    }

    /**
     * Generate and save QR code to file.
     *
     * @param string $data     QR code data.
     * @param string $filename Output filename.
     * @param array  $args     QR code arguments.
     * @return string|false File path on success, false on failure.
     */
    public function generate_and_save_qr( $data, $filename, $args = array() ) {
        $qr_url = $this->generate_qr_code( $data, $args );
        
        if ( ! $qr_url ) {
            return false;
        }

        // Download QR code image
        $response = wp_remote_get( $qr_url );
        
        if ( is_wp_error( $response ) ) {
            return false;
        }

        $image_data = wp_remote_retrieve_body( $response );
        
        if ( empty( $image_data ) ) {
            return false;
        }

        // Save to uploads directory
        $upload_dir = wp_upload_dir();
        $qr_dir = $upload_dir['path'] . '/qr-codes';
        
        if ( ! file_exists( $qr_dir ) ) {
            wp_mkdir_p( $qr_dir );
        }

        $file_path = $qr_dir . '/' . $filename;
        
        if ( file_put_contents( $file_path, $image_data ) ) {
            return $file_path;
        }

        return false;
    }

    /**
     * Get QR code for invitation with caching.
     *
     * @param string $token Invitation token.
     * @param array  $args  QR code arguments.
     * @return string QR code image URL.
     */
    public function get_cached_invitation_qr( $token, $args = array() ) {
        $cache_key = 'impro_qr_' . md5( $token . serialize( $args ) );
        $cached_url = get_transient( $cache_key );
        
        if ( $cached_url ) {
            return $cached_url;
        }

        $qr_url = $this->generate_invitation_qr( $token, $args );
        
        if ( $qr_url ) {
            // Cache for 24 hours
            set_transient( $cache_key, $qr_url, DAY_IN_SECONDS );
        }

        return $qr_url;
    }

    /**
     * Clear QR code cache.
     *
     * @param string $token Optional token to clear specific cache.
     */
    public function clear_qr_cache( $token = '' ) {
        if ( $token ) {
            // Clear specific token cache
            $cache_pattern = 'impro_qr_' . md5( $token );
            // WordPress doesn't have a built-in way to delete transients by pattern
            // This would require a custom implementation or plugin
        } else {
            // Clear all QR code caches
            // This would also require a custom implementation
        }
    }

    /**
     * Validate QR code data.
     *
     * @param string $data QR code data.
     * @return bool True if valid, false otherwise.
     */
    private function validate_qr_data( $data ) {
        // Check if data is not empty
        if ( empty( $data ) ) {
            return false;
        }

        // Check data length (QR codes have limits)
        if ( strlen( $data ) > 2000 ) {
            return false;
        }

        return true;
    }

    /**
     * Get QR code format MIME type.
     *
     * @param string $format QR code format.
     * @return string MIME type.
     */
    private function get_mime_type( $format ) {
        $mime_types = array(
            'png'  => 'image/png',
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'gif'  => 'image/gif',
            'svg'  => 'image/svg+xml'
        );

        return isset( $mime_types[ $format ] ) ? $mime_types[ $format ] : 'image/png';
    }
}

