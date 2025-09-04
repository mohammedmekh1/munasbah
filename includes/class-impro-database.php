<?php
/**
 * Database management class.
 *
 * @package Invitation_Manager_Pro
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * IMPRO_Database class.
 */
class IMPRO_Database {

    /**
     * WordPress database object.
     *
     * @var wpdb
     */
    private $wpdb;

    /**
     * Constructor.
     */
    public function __construct() {
        global $wpdb;
        $this->wpdb = $wpdb;
    }

    /**
     * Get table names.
     */
    public function get_events_table() {
        return $this->wpdb->prefix . 'impro_events';
    }

    public function get_guests_table() {
        return $this->wpdb->prefix . 'impro_guests';
    }

    public function get_invitations_table() {
        return $this->wpdb->prefix . 'impro_invitations';
    }

    public function get_rsvps_table() {
        return $this->wpdb->prefix . 'impro_rsvps';
    }

    /**
     * Create database tables.
     */
    public function create_tables() {
        $charset_collate = $this->wpdb->get_charset_collate();

        // Events table
        $events_table = $this->get_events_table();
        $sql_events = "CREATE TABLE $events_table (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            name varchar(255) NOT NULL,
            event_date date NOT NULL,
            event_time time NOT NULL,
            venue varchar(255) NOT NULL,
            address text,
            description text,
            invitation_image_url varchar(255),
            invitation_text text,
            location_details text,
            contact_info varchar(255),
            created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
            PRIMARY KEY (id),
            INDEX idx_event_date (event_date),
            INDEX idx_created_at (created_at)
        ) $charset_collate;";

        // Guests table
        $guests_table = $this->get_guests_table();
        $sql_guests = "CREATE TABLE $guests_table (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            name varchar(255) NOT NULL,
            email varchar(255),
            phone varchar(50),
            category varchar(100),
            plus_one_allowed tinyint(1) DEFAULT 0 NOT NULL,
            gender varchar(20),
            age_range varchar(50),
            relationship varchar(100),
            created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
            PRIMARY KEY (id),
            INDEX idx_email (email),
            INDEX idx_category (category),
            INDEX idx_gender (gender),
            INDEX idx_age_range (age_range),
            INDEX idx_relationship (relationship),
            INDEX idx_created_at (created_at)
        ) $charset_collate;";

        // Invitations table
        $invitations_table = $this->get_invitations_table();
        $sql_invitations = "CREATE TABLE $invitations_table (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            guest_id mediumint(9) NOT NULL,
            event_id mediumint(9) NOT NULL,
            unique_token varchar(255) NOT NULL,
            status varchar(20) NOT NULL DEFAULT 'pending',
            is_sent tinyint(1) DEFAULT 0 NOT NULL,
            is_opened tinyint(1) DEFAULT 0 NOT NULL,
            sent_at datetime,
            opened_at datetime,
            expires_at datetime,
            created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
            PRIMARY KEY (id),
            UNIQUE KEY unique_token (unique_token),
            INDEX idx_guest_id (guest_id),
            INDEX idx_event_id (event_id),
            INDEX idx_status (status),
            INDEX idx_created_at (created_at),
            FOREIGN KEY (guest_id) REFERENCES $guests_table(id) ON DELETE CASCADE,
            FOREIGN KEY (event_id) REFERENCES $events_table(id) ON DELETE CASCADE
        ) $charset_collate;";

        // RSVPs table
        $rsvps_table = $this->get_rsvps_table();
        $sql_rsvps = "CREATE TABLE $rsvps_table (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            guest_id mediumint(9) NOT NULL,
            event_id mediumint(9) NOT NULL,
            status varchar(20) NOT NULL DEFAULT 'pending',
            plus_one_attending tinyint(1) DEFAULT 0 NOT NULL,
            plus_one_name varchar(255),
            dietary_requirements text,
            response_date datetime,
            created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
            PRIMARY KEY (id),
            INDEX idx_guest_id (guest_id),
            INDEX idx_event_id (event_id),
            INDEX idx_status (status),
            INDEX idx_response_date (response_date),
            UNIQUE KEY guest_event (guest_id, event_id),
            FOREIGN KEY (guest_id) REFERENCES $guests_table(id) ON DELETE CASCADE,
            FOREIGN KEY (event_id) REFERENCES $events_table(id) ON DELETE CASCADE
        ) $charset_collate;";

        require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
        dbDelta( $sql_events );
        dbDelta( $sql_guests );
        dbDelta( $sql_invitations );
        dbDelta( $sql_rsvps );
    }

    /**
     * Drop database tables.
     */
    public function drop_tables() {
        $tables = array(
            $this->get_rsvps_table(),
            $this->get_invitations_table(),
            $this->get_guests_table(),
            $this->get_events_table()
        );

        foreach ( $tables as $table ) {
            $this->wpdb->query( "DROP TABLE IF EXISTS $table" );
        }
    }

    /**
     * Prepare SQL query safely.
     *
     * @param string $query SQL query with placeholders.
     * @param array  $args  Arguments to replace placeholders.
     * @return string Prepared SQL query.
     */
    public function prepare_query( $query, $args = array() ) {
        if ( empty( $args ) ) {
            return $query;
        }
        return $this->wpdb->prepare( $query, $args );
    }

    /**
     * Execute a prepared query.
     *
     * @param string $query SQL query.
     * @param array  $args  Query arguments.
     * @return mixed Query result.
     */
    public function execute_query( $query, $args = array() ) {
        $prepared_query = $this->prepare_query( $query, $args );
        return $this->wpdb->query( $prepared_query );
    }

    /**
     * Get results from a prepared query.
     *
     * @param string $query SQL query.
     * @param array  $args  Query arguments.
     * @return array Query results.
     */
    public function get_results( $query, $args = array() ) {
        $prepared_query = $this->prepare_query( $query, $args );
        return $this->wpdb->get_results( $prepared_query );
    }

    /**
     * Get a single row from a prepared query.
     *
     * @param string $query SQL query.
     * @param array  $args  Query arguments.
     * @return object|null Single row result.
     */
    public function get_row( $query, $args = array() ) {
        $prepared_query = $this->prepare_query( $query, $args );
        return $this->wpdb->get_row( $prepared_query );
    }

    /**
     * Get a single variable from a prepared query.
     *
     * @param string $query SQL query.
     * @param array  $args  Query arguments.
     * @return string|null Single variable result.
     */
    public function get_var( $query, $args = array() ) {
        $prepared_query = $this->prepare_query( $query, $args );
        return $this->wpdb->get_var( $prepared_query );
    }

    /**
     * Insert data into a table.
     *
     * @param string $table Table name.
     * @param array  $data  Data to insert.
     * @param array  $format Data format.
     * @return int|false Insert ID on success, false on failure.
     */
    public function insert( $table, $data, $format = null ) {
        $result = $this->wpdb->insert( $table, $data, $format );
        return $result ? $this->wpdb->insert_id : false;
    }

    /**
     * Update data in a table.
     *
     * @param string $table  Table name.
     * @param array  $data   Data to update.
     * @param array  $where  WHERE conditions.
     * @param array  $format Data format.
     * @param array  $where_format WHERE format.
     * @return int|false Number of rows updated, false on failure.
     */
    public function update( $table, $data, $where, $format = null, $where_format = null ) {
        return $this->wpdb->update( $table, $data, $where, $format, $where_format );
    }

    /**
     * Delete data from a table.
     *
     * @param string $table  Table name.
     * @param array  $where  WHERE conditions.
     * @param array  $where_format WHERE format.
     * @return int|false Number of rows deleted, false on failure.
     */
    public function delete( $table, $where, $where_format = null ) {
        return $this->wpdb->delete( $table, $where, $where_format );
    }
}

