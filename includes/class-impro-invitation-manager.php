<?php
/**
 * Invitation management class.
 *
 * @package Invitation_Manager_Pro
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * IMPRO_Invitation_Manager class.
 */
class IMPRO_Invitation_Manager {

    /**
     * Database instance.
     *
     * @var IMPRO_Database
     */
    private $database;

    /**
     * Constructor.
     */
    public function __construct() {
        $this->database = new IMPRO_Database();
    }

    /**
     * Create a new invitation.
     *
     * @param array $invitation_data Invitation data.
     * @return int|false Invitation ID on success, false on failure.
     */
    public function create_invitation( $invitation_data ) {
        $sanitized_data = $this->sanitize_invitation_data( $invitation_data );
        
        if ( ! $this->validate_invitation_data( $sanitized_data ) ) {
            return false;
        }

        // Generate unique token if not provided
        if ( empty( $sanitized_data['unique_token'] ) ) {
            $sanitized_data['unique_token'] = $this->generate_unique_token();
        }

        // Set expiration date if not provided
        if ( empty( $sanitized_data['expires_at'] ) ) {
            $expiry_days = get_option( 'impro_invitation_expiry', 30 );
            $sanitized_data['expires_at'] = date( 'Y-m-d H:i:s', strtotime( "+{$expiry_days} days" ) );
        }

        $table = $this->database->get_invitations_table();
        return $this->database->insert( $table, $sanitized_data );
    }

    /**
     * Update an existing invitation.
     *
     * @param int   $invitation_id   Invitation ID.
     * @param array $invitation_data Invitation data.
     * @return bool True on success, false on failure.
     */
    public function update_invitation( $invitation_id, $invitation_data ) {
        $sanitized_data = $this->sanitize_invitation_data( $invitation_data );

        $table = $this->database->get_invitations_table();
        $result = $this->database->update( 
            $table, 
            $sanitized_data, 
            array( 'id' => $invitation_id ),
            null,
            array( '%d' )
        );

        return $result !== false;
    }

    /**
     * Delete an invitation.
     *
     * @param int $invitation_id Invitation ID.
     * @return bool True on success, false on failure.
     */
    public function delete_invitation( $invitation_id ) {
        $table = $this->database->get_invitations_table();
        $result = $this->database->delete( 
            $table, 
            array( 'id' => $invitation_id ),
            array( '%d' )
        );

        return $result !== false;
    }

    /**
     * Get invitation by ID.
     *
     * @param int $invitation_id Invitation ID.
     * @return object|null Invitation object or null if not found.
     */
    public function get_invitation( $invitation_id ) {
        $table = $this->database->get_invitations_table();
        $query = "SELECT * FROM $table WHERE id = %d";
        return $this->database->get_row( $query, array( $invitation_id ) );
    }

    /**
     * Get invitation by token.
     *
     * @param string $token Invitation token.
     * @return object|null Invitation object or null if not found.
     */
    public function get_invitation_by_token( $token ) {
        $table = $this->database->get_invitations_table();
        $query = "SELECT * FROM $table WHERE unique_token = %s";
        return $this->database->get_row( $query, array( $token ) );
    }

    public function get_invitations( $args = array() ) {
        $defaults = array(
            'orderby'  => 'created_at',
            'order'    => 'DESC',
            'limit'    => 0,
            'offset'   => 0,
            'status'   => 'all', // all, pending, sent, opened
            'event_id' => 0,
            'guest_id' => 0,
            'search'   => ''
        );

        $args = wp_parse_args( $args, $defaults );
        $table = $this->database->get_invitations_table();
        $guests_table = $this->database->get_guests_table();
        $events_table = $this->database->get_events_table();
        
        $query = "SELECT i.*, g.name as guest_name, g.email as guest_email, e.name as event_name, e.event_date 
                  FROM $table i
                  LEFT JOIN $guests_table g ON i.guest_id = g.id
                  LEFT JOIN $events_table e ON i.event_id = e.id";
        
        $where_conditions = array();
        $query_args = array();

        // Add event_id filter
        if ( $args['event_id'] > 0 ) {
            $where_conditions[] = "i.event_id = %d";
            $query_args[] = $args['event_id'];
        }

        // Add guest_id filter
        if ( $args['guest_id'] > 0 ) {
            $where_conditions[] = "i.guest_id = %d";
            $query_args[] = $args['guest_id'];
        }

        // Add status filter
        if ( $args['status'] !== 'all' ) {
            if ( $args['status'] === 'sent' ) {
                $where_conditions[] = "i.is_sent = 1";
            } elseif ( $args['status'] === 'opened' ) {
                $where_conditions[] = "i.is_opened = 1";
            } elseif ( $args['status'] === 'pending' ) {
                $where_conditions[] = "i.is_sent = 0";
            }
        }

        // Add search filter
        if ( ! empty( $args['search'] ) ) {
            $where_conditions[] = "(g.name LIKE %s OR g.email LIKE %s OR e.name LIKE %s)";
            $search_term = '%' . $args['search'] . '%';
            $query_args[] = $search_term;
            $query_args[] = $search_term;
            $query_args[] = $search_term;
        }

        // Add WHERE clause if conditions exist
        if ( ! empty( $where_conditions ) ) {
            $query .= " WHERE " . implode( ' AND ', $where_conditions );
        }

        // Add ORDER BY
        $query .= " ORDER BY " . sanitize_sql_orderby( $args['orderby'] . ' ' . $args['order'] );

        // Add LIMIT
        if ( $args['limit'] > 0 ) {
            $query .= " LIMIT " . intval( $args['offset'] ) . ", " . intval( $args['limit'] );
        }

        return $this->database->get_results( $query, $query_args );
    }

    /**
     * Get invitations for a guest.
     *
     * @param int $guest_id Guest ID.
     * @return array Array of invitation objects.
     */
    public function get_guest_invitations( $guest_id ) {
        return $this->get_invitations( array( 'guest_id' => $guest_id ) );
    }

    /**
     * Get invitations for an event.
     *
     * @param int   $event_id Event ID.
     * @param array $args     Query arguments.
     * @return array Array of invitation objects.
     */
    public function get_event_invitations( $event_id, $args = array() ) {
        $args['event_id'] = $event_id;
        return $this->get_invitations( $args );
    }

    /**
     * Send invitation via email.
     *
     * @param int $invitation_id Invitation ID.
     * @return bool True on success, false on failure.
     */
    public function send_invitation( $invitation_id, $send_sms = false ) {
        $invitation = $this->get_invitation( $invitation_id );
        if ( ! $invitation ) {
            return false;
        }

        // Check if already sent
        if ( $invitation->is_sent ) {
            return false;
        }

        // Get guest and event data
        $guest_manager = new IMPRO_Guest_Manager();
        $event_manager = new IMPRO_Event_Manager();
        
        $guest = $guest_manager->get_guest( $invitation->guest_id );
        $event = $event_manager->get_event( $invitation->event_id );

        if ( ! $guest || ! $event ) {
            return false;
        }

        $email_sent = false;
        $sms_sent = false;

        // Send email if enabled and email exists
        if ( get_option( 'impro_enable_email', 1 ) && ! empty( $guest->email ) ) {
            // Prepare email content
            $invitation_url = $this->get_invitation_url( $invitation->unique_token );
            $subject = $this->get_email_subject( $event );
            $message = $this->get_email_message( $guest, $event, $invitation_url );

            // Send email
            $headers = array( 'Content-Type: text/html; charset=UTF-8' );
            $email_sent = wp_mail( $guest->email, $subject, $message, $headers );
        }

        // Send SMS if enabled and phone exists and send_sms is true
        if ( get_option( 'impro_enable_sms', 0 ) && ! empty( $guest->phone ) && $send_sms ) {
            $sms_message = $this->get_sms_message( $guest, $event, $invitation_url );
            // In a real scenario, you would integrate with an SMS gateway API here.
            // For demonstration, we'll just log it.
            error_log( 'Sending SMS to ' . $guest->phone . ': ' . $sms_message );
            $sms_sent = true; // Assume success for now
        }

        if ( $email_sent || $sms_sent ) {
            // Update invitation status
            $this->update_invitation( $invitation_id, array(
                'is_sent' => 1,
                'sent_at' => current_time( 'mysql' )
            ) );
            return true;
        }

        return false;
    }

    /**
     * Mark invitation as opened.
     *
     * @param string $token Invitation token.
     * @return bool True on success, false on failure.
     */
    public function mark_as_opened( $token ) {
        $invitation = $this->get_invitation_by_token( $token );
        if ( ! $invitation ) {
            return false;
        }

        // Check if already opened
        if ( $invitation->is_opened ) {
            return true;
        }

        return $this->update_invitation( $invitation->id, array(
            'is_opened' => 1,
            'opened_at' => current_time( 'mysql' )
        ) );
    }

    /**
     * Create invitations for multiple guests.
     *
     * @param int   $event_id   Event ID.
     * @param array $guest_ids  Array of guest IDs.
     * @return array Results array with created count and errors.
     */
    public function create_bulk_invitations( $event_id, $guest_ids ) {
        $created = 0;
        $errors = array();

        foreach ( $guest_ids as $guest_id ) {
            $invitation_data = array(
                'guest_id' => $guest_id,
                'event_id' => $event_id,
                'status'   => 'pending'
            );

            $invitation_id = $this->create_invitation( $invitation_data );
            if ( $invitation_id ) {
                $created++;
            } else {
                $errors[] = sprintf( __( 'فشل في إنشاء دعوة للضيف ID: %d', 'invitation-manager-pro' ), $guest_id );
            }
        }

        return array(
            'created' => $created,
            'errors'  => $errors
        );
    }

    /**
     * Get invitation statistics.
     *
     * @param int $event_id Optional event ID to filter by.
     * @return array Invitation statistics.
     */
    public function get_invitation_statistics( $event_id = 0 ) {
        $table = $this->database->get_invitations_table();
        
        $where_clause = '';
        $query_args = array();
        
        if ( $event_id > 0 ) {
            $where_clause = ' WHERE event_id = %d';
            $query_args[] = $event_id;
        }

        $total = $this->database->get_var( 
            $this->database->prepare_query( "SELECT COUNT(*) FROM $table" . $where_clause, $query_args )
        );
        
        $sent = $this->database->get_var( 
            $this->database->prepare_query( "SELECT COUNT(*) FROM $table" . $where_clause . ( $where_clause ? ' AND' : ' WHERE' ) . " is_sent = 1", $query_args )
        );
        
        $opened = $this->database->get_var( 
            $this->database->prepare_query( "SELECT COUNT(*) FROM $table" . $where_clause . ( $where_clause ? ' AND' : ' WHERE' ) . " is_opened = 1", $query_args )
        );

        return array(
            'total'      => intval( $total ),
            'sent'       => intval( $sent ),
            'opened'     => intval( $opened ),
            'pending'    => intval( $total ) - intval( $sent ),
            'not_opened' => intval( $sent ) - intval( $opened )
        );
    }

    /**
     * Generate unique token.
     *
     * @return string Unique token.
     */
    private function generate_unique_token() {
        do {
            $token = bin2hex( random_bytes( 32 ) );
        } while ( $this->token_exists( $token ) );

        return $token;
    }

    /**
     * Check if token exists.
     *
     * @param string $token Token to check.
     * @return bool True if exists, false otherwise.
     */
    private function token_exists( $token ) {
        $table = $this->database->get_invitations_table();
        $count = $this->database->get_var( 
            "SELECT COUNT(*) FROM $table WHERE unique_token = %s",
            array( $token )
        );
        return intval( $count ) > 0;
    }

    /**
     * Get invitation URL.
     *
     * @param string $token Invitation token.
     * @return string Invitation URL.
     */
    private function get_invitation_url( $token ) {
        return home_url( '/invitation/' . $token );
    }

    /**
     * Get email subject.
     *
     * @param object $event Event object.
     * @return string Email subject.
     */
    private function get_email_subject( $event ) {
        $template = get_option( 'impro_email_subject', __( 'دعوة لحضور {event_name}', 'invitation-manager-pro' ) );
        return str_replace( '{event_name}', $event->name, $template );
    }

    /**
     * Get email message.
     *
     * @param object $guest         Guest object.
     * @param object $event         Event object.
     * @param string $invitation_url Invitation URL.
     * @return string Email message.
     */
    private function get_email_message( $guest, $event, $invitation_url ) {
        $template = get_option( 'impro_email_template', 
            __( 'مرحباً {guest_name},<br><br>يسعدنا دعوتكم لحضور {event_name} في {event_date} بـ {venue}.<br><br>يرجى تأكيد حضوركم من خلال الرابط التالي:<br><a href="{invitation_url}">تأكيد الحضور</a><br><br>مع خالص التحية', 'invitation-manager-pro' )
        );

        $replacements = array(
            '{guest_name}'     => $guest->name,
            '{event_name}'     => $event->name,
            '{event_date}'     => $event->event_date,
            '{venue}'          => $event->venue,
            '{invitation_url}' => $invitation_url
        );

        return str_replace( array_keys( $replacements ), array_values( $replacements ), $template );
    }

    /**
     * Sanitize invitation data.
     *
     * @param array $data Raw invitation data.
     * @return array Sanitized invitation data.
     */
    private function sanitize_invitation_data( $data ) {
        $sanitized = array();

        if ( isset( $data['guest_id'] ) ) {
            $sanitized['guest_id'] = intval( $data['guest_id'] );
        }

        if ( isset( $data['event_id'] ) ) {
            $sanitized['event_id'] = intval( $data['event_id'] );
        }

        if ( isset( $data['unique_token'] ) ) {
            $sanitized['unique_token'] = sanitize_text_field( $data['unique_token'] );
        }

        if ( isset( $data['status'] ) ) {
            $sanitized['status'] = sanitize_text_field( $data['status'] );
        }

        if ( isset( $data['is_sent'] ) ) {
            $sanitized['is_sent'] = intval( $data['is_sent'] );
        }

        if ( isset( $data['is_opened'] ) ) {
            $sanitized['is_opened'] = intval( $data['is_opened'] );
        }

        if ( isset( $data['sent_at'] ) ) {
            $sanitized['sent_at'] = sanitize_text_field( $data['sent_at'] );
        }

        if ( isset( $data['opened_at'] ) ) {
            $sanitized['opened_at'] = sanitize_text_field( $data['opened_at'] );
        }

        if ( isset( $data['expires_at'] ) ) {
            $sanitized['expires_at'] = sanitize_text_field( $data['expires_at'] );
        }

        return $sanitized;
    }

    /**
     * Validate invitation data.
     *
     * @param array $data Invitation data.
     * @return bool True if valid, false otherwise.
     */
    private function validate_invitation_data( $data ) {
        // Required fields
        if ( empty( $data['guest_id'] ) || empty( $data['event_id'] ) ) {
            return false;
        }

        return true;
    }
}



    /**
     * Get SMS message.
     *
     * @param object $guest         Guest object.
     * @param object $event         Event object.
     * @param string $invitation_url Invitation URL.
     * @return string SMS message.
     */
    private function get_sms_message( $guest, $event, $invitation_url ) {
        $template = get_option( 'impro_sms_template', 
            __( 'مرحباً [guest_name], ندعوك لحضور [event_name] في [event_date]. رابط الدعوة: [invitation_link]', 'invitation-manager-pro' )
        );

        $replacements = array(
            '[guest_name]'     => $guest->name,
            '[event_name]'     => $event->name,
            '[event_date]'     => $event->event_date,
            '[invitation_link]' => $invitation_url
        );

        return str_replace( array_keys( $replacements ), array_values( $replacements ), $template );
    }


