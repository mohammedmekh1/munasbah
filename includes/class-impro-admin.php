<?php
/**
 * Admin interface class.
 *
 * @package Invitation_Manager_Pro
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * IMPRO_Admin class.
 */
class IMPRO_Admin {

    /**
     * Constructor.
     */
    public function __construct() {
        $this->init_hooks();
    }

    /**
     * Initialize admin hooks.
     */
    private function init_hooks() {
        add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_scripts' ) );
        add_action( 'admin_init', array( $this, 'handle_admin_actions' ) );
        add_action( 'wp_ajax_impro_send_invitation', array( $this, 'ajax_send_invitation' ) );
        add_action( 'wp_ajax_impro_bulk_send_invitations', array( $this, 'ajax_bulk_send_invitations' ) );
        add_action( 'wp_ajax_impro_export_data', array( $this, 'ajax_export_data' ) );
        add_action( 'wp_ajax_impro_create_guest', array( $this, 'ajax_create_guest' ) );
        add_action( 'wp_ajax_impro_update_guest', array( $this, 'ajax_update_guest' ) );
        add_action( 'wp_ajax_impro_delete_guest', array( $this, 'ajax_delete_guest' ) );
        add_action( 'wp_ajax_impro_import_guests', array( $this, 'ajax_import_guests' ) );
        add_action( 'wp_ajax_impro_create_event', array( $this, 'ajax_create_event' ) );
        add_action( 'wp_ajax_impro_update_event', array( $this, 'ajax_update_event' ) );
        add_action( 'wp_ajax_impro_delete_event', array( $this, 'ajax_delete_event' ) );
        add_action( 'wp_ajax_impro_get_guest_data', array( $this, 'ajax_get_guest_data' ) );
        add_action( 'wp_ajax_impro_get_event_data', array( $this, 'ajax_get_event_data' ) );
        add_action( 'wp_ajax_impro_save_settings', array( $this, 'ajax_save_settings' ) );
        add_action( 'wp_ajax_impro_update_rsvp', array( $this, 'ajax_update_rsvp' ) );
        add_action( 'wp_ajax_impro_filter_events', array( $this, 'ajax_filter_events' ) );
        add_action( 'wp_ajax_impro_filter_guests', array( $this, 'ajax_filter_guests' ) );
        add_action( 'wp_ajax_impro_filter_invitations', array( $this, 'ajax_filter_invitations' ) );
        add_action( 'wp_ajax_impro_filter_rsvps', array( $this, 'ajax_filter_rsvps' ) );
        add_filter( 'set-screen-option', array( $this, 'set_screen_option' ), 10, 3 );
    }

    /**
     * Add admin menu.
     */
    public function add_admin_menu() {
        $capability = 'manage_events';
        
        // Main menu
        add_menu_page(
            __( 'إدارة الدعوات', 'invitation-manager-pro' ),
            __( 'إدارة الدعوات', 'invitation-manager-pro' ),
            $capability,
            'impro-dashboard',
            array( $this, 'dashboard_page' ),
            'dashicons-calendar-alt',
            30
        );

        // Dashboard
        add_submenu_page(
            'impro-dashboard',
            __( 'لوحة التحكم', 'invitation-manager-pro' ),
            __( 'لوحة التحكم', 'invitation-manager-pro' ),
            $capability,
            'impro-dashboard',
            array( $this, 'dashboard_page' )
        );

        // Events
        add_submenu_page(
            'impro-dashboard',
            __( 'المناسبات', 'invitation-manager-pro' ),
            __( 'المناسبات', 'invitation-manager-pro' ),
            $capability,
            'impro-events',
            array( $this, 'events_page' )
        );

        // Guests
        add_submenu_page(
            'impro-dashboard',
            __( 'المدعوين', 'invitation-manager-pro' ),
            __( 'المدعوين', 'invitation-manager-pro' ),
            'manage_guests',
            'impro-guests',
            array( $this, 'guests_page' )
        );

        // Invitations
        add_submenu_page(
            'impro-dashboard',
            __( 'الدعوات', 'invitation-manager-pro' ),
            __( 'الدعوات', 'invitation-manager-pro' ),
            'manage_invitations',
            'impro-invitations',
            array( $this, 'invitations_page' )
        );

        // RSVPs
        add_submenu_page(
            'impro-dashboard',
            __( 'ردود الحضور', 'invitation-manager-pro' ),
            __( 'ردود الحضور', 'invitation-manager-pro' ),
            'manage_invitations',
            'impro-rsvps',
            array( $this, 'rsvps_page' )
        );

        // Statistics
        add_submenu_page(
            'impro-dashboard',
            __( 'الإحصائيات', 'invitation-manager-pro' ),
            __( 'الإحصائيات', 'invitation-manager-pro' ),
            'view_statistics',
            'impro-statistics',
            array( $this, 'statistics_page' )
        );

        // Settings
        add_submenu_page(
            'impro-dashboard',
            __( 'الإعدادات', 'invitation-manager-pro' ),
            __( 'الإعدادات', 'invitation-manager-pro' ),
            'manage_options',
            'impro-settings',
            array( $this, 'settings_page' )
        );
    }

    /**
     * Enqueue admin scripts and styles.
     *
     * @param string $hook Current admin page hook.
     */
    public function enqueue_admin_scripts( $hook ) {
        // Only load on plugin pages
        if ( strpos( $hook, 'impro' ) === false ) {
            return;
        }

        // Enqueue WordPress media scripts
        wp_enqueue_media();

        // Enqueue admin CSS
        wp_enqueue_style(
            'impro-admin-style',
            IMPRO_URL . 'assets/css/admin.css',
            array(),
            IMPRO_VERSION
        );

        // Enqueue admin JavaScript
        wp_enqueue_script(
            'impro-admin-script',
            IMPRO_URL . 'assets/js/admin.js',
            array( 'jquery', 'wp-util' ),
            IMPRO_VERSION,
            true
        );

        // Localize script
        wp_localize_script( 'impro-admin-script', 'impro_admin', array(
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'impro_admin_nonce' ),
            'strings'  => array(
                'confirm_delete' => __( 'هل أنت متأكد من الحذف؟', 'invitation-manager-pro' ),
                'sending'        => __( 'جاري الإرسال...', 'invitation-manager-pro' ),
                'sent'           => __( 'تم الإرسال', 'invitation-manager-pro' ),
                'error'          => __( 'حدث خطأ', 'invitation-manager-pro' )
            )
        ) );

        // Chart.js for statistics
        if ( $hook === 'invitation-manager-pro_page_impro-statistics' ) {
            wp_enqueue_script(
                'chart-js',
                'https://cdn.jsdelivr.net/npm/chart.js',
                array(),
                '3.9.1',
                true
            );
        }

        // Enqueue custom admin CSS for new features
        wp_enqueue_style(
            'impro-custom-admin-style',
            IMPRO_URL . 'assets/css/custom-admin.css',
            array(),
            IMPRO_VERSION
        );

        // Enqueue custom admin JavaScript for new features
        wp_enqueue_script(
            'impro-custom-admin-script',
            IMPRO_URL . 'assets/js/custom-admin.js',
            array( 'jquery', 'wp-util', 'jquery-ui-dialog' ), // Add jquery-ui-dialog for modals
            IMPRO_VERSION,
            true
        );
    }

    /**
     * Handle admin actions.
     */
    public function handle_admin_actions() {
        if ( ! isset( $_POST['impro_action'] ) || ! isset( $_POST['_wpnonce'] ) ) {
            return;
        }

        $action = sanitize_text_field( $_POST['impro_action'] );
        $nonce = sanitize_text_field( $_POST['_wpnonce'] );

        if ( ! wp_verify_nonce( $nonce, 'impro_admin_action' ) ) {
            wp_die( __( 'فشل في التحقق من الأمان', 'invitation-manager-pro' ) );
        }

        switch ( $action ) {
            case 'create_event':
                $this->handle_create_event();
                break;
            case 'update_event':
                $this->handle_update_event();
                break;
            case 'delete_event':
                $this->handle_delete_event();
                break;
            case 'create_guest':
                $this->handle_create_guest();
                break;
            case 'update_guest':
                $this->handle_update_guest();
                break;
            case 'delete_guest':
                $this->handle_delete_guest();
                break;
            case 'import_guests':
                $this->handle_import_guests();
                break;
            case 'save_settings':
                $this->handle_save_settings();
                break;
        }
    }

    /**
     * Dashboard page.
     */
    public function dashboard_page() {
        $event_manager = new IMPRO_Event_Manager();
        $guest_manager = new IMPRO_Guest_Manager();
        $rsvp_manager = new IMPRO_RSVP_Manager();
        $invitation_manager = new IMPRO_Invitation_Manager();

        $stats = array(
            'events' => $event_manager->get_event_statistics(),
            'guests' => $guest_manager->get_guest_statistics(),
            'rsvps'  => $rsvp_manager->get_overall_rsvp_statistics(),
            'invitations' => $invitation_manager->get_invitation_statistics()
        );

        include IMPRO_PATH . 'admin/dashboard.php';
    }

    /**
     * Events page.
     */
    public function events_page() {
        $event_manager = new IMPRO_Event_Manager();
        
        $action = isset( $_GET['action'] ) ? sanitize_text_field( $_GET['action'] ) : 'list';
        $event_id = isset( $_GET['event_id'] ) ? intval( $_GET['event_id'] ) : 0;

        switch ( $action ) {
            case 'add':
                include IMPRO_PATH . 'admin/event-form.php';
                break;
            case 'edit':
                $event = $event_manager->get_event( $event_id );
                if ( ! $event ) {
                    wp_die( __( 'المناسبة غير موجودة', 'invitation-manager-pro' ) );
                }
                include IMPRO_PATH . 'admin/event-form.php';
                break;
            case 'view':
                $event = $event_manager->get_event( $event_id );
                if ( ! $event ) {
                    wp_die( __( 'المناسبة غير موجودة', 'invitation-manager-pro' ) );
                }
                include IMPRO_PATH . 'admin/event-view.php';
                break;
            default:
                $events = $event_manager->get_events();
                include IMPRO_PATH . 'admin/events-list.php';
                break;
        }
    }

    /**
     * Guests page.
     */
    public function guests_page() {
        $guest_manager = new IMPRO_Guest_Manager();
        
        $action = isset( $_GET['action'] ) ? sanitize_text_field( $_GET['action'] ) : 'list';
        $guest_id = isset( $_GET['guest_id'] ) ? intval( $_GET['guest_id'] ) : 0;

        switch ( $action ) {
            case 'add':
                include IMPRO_PATH . 'admin/guest-form.php';
                break;
            case 'edit':
                $guest = $guest_manager->get_guest( $guest_id );
                if ( ! $guest ) {
                    wp_die( __( 'الضيف غير موجود', 'invitation-manager-pro' ) );
                }
                include IMPRO_PATH . 'admin/guest-form.php';
                break;
            case 'import':
                include IMPRO_PATH . 'admin/guests-import.php';
                break;
            default:
                $guests = $guest_manager->get_guests();
                include IMPRO_PATH . 'admin/guests-list.php';
                break;
        }
    }

    /**
     * Invitations page.
     */
    public function invitations_page() {
        $invitation_manager = new IMPRO_Invitation_Manager();
        $event_manager = new IMPRO_Event_Manager();
        
        $event_id = isset( $_GET['event_id'] ) ? intval( $_GET['event_id'] ) : 0;
        
        if ( $event_id ) {
            $event = $event_manager->get_event( $event_id );
            $invitations = $invitation_manager->get_event_invitations( $event_id );
        } else {
            $event = null;
            $invitations = array();
        }
        
        $events = $event_manager->get_events();
        
        include IMPRO_PATH . 'admin/invitations-list.php';
    }

    /**
     * RSVPs page.
     */
    public function rsvps_page() {
        $rsvp_manager = new IMPRO_RSVP_Manager();
        $event_manager = new IMPRO_Event_Manager();
        
        $event_id = isset( $_GET['event_id'] ) ? intval( $_GET['event_id'] ) : 0;
        
        if ( $event_id ) {
            $event = $event_manager->get_event( $event_id );
            $rsvps = $rsvp_manager->get_event_rsvps( $event_id );
            $stats = $rsvp_manager->get_event_rsvp_statistics( $event_id );
        } else {
            $event = null;
            $rsvps = array();
            $stats = $rsvp_manager->get_overall_rsvp_statistics();
        }
        
        $events = $event_manager->get_events();
        
        include IMPRO_PATH . 'admin/rsvps-list.php';
    }

    /**
     * Statistics page.
     */
    public function statistics_page() {
        $event_manager = new IMPRO_Event_Manager();
        $guest_manager = new IMPRO_Guest_Manager();
        $rsvp_manager = new IMPRO_RSVP_Manager();
        $invitation_manager = new IMPRO_Invitation_Manager();

        $stats = array(
            'events' => $event_manager->get_event_statistics(),
            'guests' => $guest_manager->get_guest_statistics(),
            'rsvps'  => $rsvp_manager->get_overall_rsvp_statistics(),
            'invitations' => $invitation_manager->get_invitation_statistics()
        );

        include IMPRO_PATH . 'admin/statistics.php';
    }

    /**
     * Settings page.
     */
    public function settings_page() {
        include IMPRO_PATH . 'admin/settings.php';
    }

    /**
     * Handle create event.
     */
    private function handle_create_event() {
        if ( ! current_user_can( 'manage_events' ) ) {
            wp_die( __( 'غير مصرح لك بهذا الإجراء', 'invitation-manager-pro' ) );
        }

        $event_data = $this->sanitize_event_form_data( $_POST );
        $event_manager = new IMPRO_Event_Manager();
        
        $event_id = $event_manager->create_event( $event_data );
        
        if ( $event_id ) {
            wp_redirect( admin_url( 'admin.php?page=impro-events&action=view&event_id=' . $event_id . '&message=created' ) );
        } else {
            wp_redirect( admin_url( 'admin.php?page=impro-events&action=add&error=create_failed' ) );
        }
        exit;
    }

    /**
     * Handle update event.
     */
    private function handle_update_event() {
        if ( ! current_user_can( 'manage_events' ) ) {
            wp_die( __( 'غير مصرح لك بهذا الإجراء', 'invitation-manager-pro' ) );
        }

        $event_id = intval( $_POST['event_id'] );
        $event_data = $this->sanitize_event_form_data( $_POST );
        $event_manager = new IMPRO_Event_Manager();
        
        $result = $event_manager->update_event( $event_id, $event_data );
        
        if ( $result ) {
            wp_redirect( admin_url( 'admin.php?page=impro-events&action=view&event_id=' . $event_id . '&message=updated' ) );
        } else {
            wp_redirect( admin_url( 'admin.php?page=impro-events&action=edit&event_id=' . $event_id . '&error=update_failed' ) );
        }
        exit;
    }

    /**
     * Handle delete event.
     */
    private function handle_delete_event() {
        if ( ! current_user_can( 'manage_events' ) ) {
            wp_die( __( 'غير مصرح لك بهذا الإجراء', 'invitation-manager-pro' ) );
        }

        $event_id = intval( $_POST['event_id'] );
        $event_manager = new IMPRO_Event_Manager();
        
        $result = $event_manager->delete_event( $event_id );
        
        if ( $result ) {
            wp_redirect( admin_url( 'admin.php?page=impro-events&message=deleted' ) );
        } else {
            wp_redirect( admin_url( 'admin.php?page=impro-events&error=delete_failed' ) );
        }
        exit;
    }

    /**
     * Handle create guest.
     */
    private function handle_create_guest() {
        if ( ! current_user_can( 'manage_guests' ) ) {
            wp_die( __( 'غير مصرح لك بهذا الإجراء', 'invitation-manager-pro' ) );
        }

        $guest_data = $this->sanitize_guest_form_data( $_POST );
        $guest_manager = new IMPRO_Guest_Manager();
        
        $guest_id = $guest_manager->create_guest( $guest_data );
        
        if ( $guest_id ) {
            wp_redirect( admin_url( 'admin.php?page=impro-guests&message=created' ) );
        } else {
            wp_redirect( admin_url( 'admin.php?page=impro-guests&action=add&error=create_failed' ) );
        }
        exit;
    }

    /**
     * Handle update guest.
     */
    private function handle_update_guest() {
        if ( ! current_user_can( 'manage_guests' ) ) {
            wp_die( __( 'غير مصرح لك بهذا الإجراء', 'invitation-manager-pro' ) );
        }

        $guest_id = intval( $_POST['guest_id'] );
        $guest_data = $this->sanitize_guest_form_data( $_POST );
        $guest_manager = new IMPRO_Guest_Manager();
        
        $result = $guest_manager->update_guest( $guest_id, $guest_data );
        
        if ( $result ) {
            wp_redirect( admin_url( 'admin.php?page=impro-guests&message=updated' ) );
        } else {
            wp_redirect( admin_url( 'admin.php?page=impro-guests&action=edit&guest_id=' . $guest_id . '&error=update_failed' ) );
        }
        exit;
    }

    /**
     * Handle delete guest.
     */
    private function handle_delete_guest() {
        if ( ! current_user_can( 'manage_guests' ) ) {
            wp_die( __( 'غير مصرح لك بهذا الإجراء', 'invitation-manager-pro' ) );
        }

        $guest_id = intval( $_POST['guest_id'] );
        $guest_manager = new IMPRO_Guest_Manager();
        
        $result = $guest_manager->delete_guest( $guest_id );
        
        if ( $result ) {
            wp_redirect( admin_url( 'admin.php?page=impro-guests&message=deleted' ) );
        } else {
            wp_redirect( admin_url( 'admin.php?page=impro-guests&error=delete_failed' ) );
        }
        exit;
    }

    /**
     * Handle import guests.
     */
    private function handle_import_guests() {
        if ( ! current_user_can( 'manage_guests' ) ) {
            wp_die( __( 'غير مصرح لك بهذا الإجراء', 'invitation-manager-pro' ) );
        }

        if ( ! isset( $_FILES['csv_file'] ) || $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK ) {
            wp_redirect( admin_url( 'admin.php?page=impro-guests&action=import&error=upload_failed' ) );
            exit;
        }

        $guest_manager = new IMPRO_Guest_Manager();
        $result = $guest_manager->import_guests_from_csv( $_FILES['csv_file']['tmp_name'] );
        
        if ( $result['success'] ) {
            wp_redirect( admin_url( 'admin.php?page=impro-guests&message=imported&imported=' . $result['imported'] ) );
        } else {
            wp_redirect( admin_url( 'admin.php?page=impro-guests&action=import&error=import_failed' ) );
        }
        exit;
    }

    /**
     * Handle save settings.
     */
    private function handle_save_settings() {
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( __( 'غير مصرح لك بهذا الإجراء', 'invitation-manager-pro' ) );
        }

        $settings = $this->sanitize_settings_data( $_POST );
        
        foreach ( $settings as $key => $value ) {
            update_option( $key, $value );
        }
        
        wp_redirect( admin_url( 'admin.php?page=impro-settings&message=saved' ) );
        exit;
    }

    /**
     * AJAX send invitation.
     */
    public function ajax_send_invitation() {
        check_ajax_referer( 'impro_admin_nonce', 'nonce' );
        
        if ( ! current_user_can( 'manage_invitations' ) ) {
            wp_send_json_error( __( 'غير مصرح لك بهذا الإجراء', 'invitation-manager-pro' ) );
        }

        $invitation_id = intval( $_POST['invitation_id'] );
        $invitation_manager = new IMPRO_Invitation_Manager();
        
        $result = $invitation_manager->send_invitation( $invitation_id );
        
        if ( $result ) {
            wp_send_json_success( __( 'تم إرسال الدعوة بنجاح', 'invitation-manager-pro' ) );
        } else {
            wp_send_json_error( __( 'فشل في إرسال الدعوة', 'invitation-manager-pro' ) );
        }
    }

    /**
     * AJAX bulk send invitations.
     */
    public function ajax_bulk_send_invitations() {
        check_ajax_referer( 'impro_admin_nonce', 'nonce' );
        
        if ( ! current_user_can( 'manage_invitations' ) ) {
            wp_send_json_error( __( 'غير مصرح لك بهذا الإجراء', 'invitation-manager-pro' ) );
        }

        $invitation_ids = array_map( 'intval', $_POST['invitation_ids'] );
        $invitation_manager = new IMPRO_Invitation_Manager();
        
        $sent = 0;
        $failed = 0;
        
        foreach ( $invitation_ids as $invitation_id ) {
            if ( $invitation_manager->send_invitation( $invitation_id ) ) {
                $sent++;
            } else {
                $failed++;
            }
        }
        
        wp_send_json_success( array(
            'sent'   => $sent,
            'failed' => $failed,
            'message' => sprintf( __( 'تم إرسال %d دعوة، فشل في إرسال %d دعوة', 'invitation-manager-pro' ), $sent, $failed )
        ) );
    }

    /**
     * AJAX export data.
     */
    public function ajax_export_data() {
        check_ajax_referer( 'impro_admin_nonce', 'nonce' );
        
        if ( ! current_user_can( 'export_data' ) ) {
            wp_send_json_error( __( 'غير مصرح لك بهذا الإجراء', 'invitation-manager-pro' ) );
        }

        $type = sanitize_text_field( $_POST['type'] );
        $event_id = isset( $_POST['event_id'] ) ? intval( $_POST['event_id'] ) : 0;
        
        switch ( $type ) {
            case 'guests':
                $guest_manager = new IMPRO_Guest_Manager();
                $file_path = $guest_manager->export_guests_to_csv();
                break;
            case 'rsvps':
                $rsvp_manager = new IMPRO_RSVP_Manager();
                $file_path = $rsvp_manager->export_rsvps_to_csv( $event_id );
                break;
            default:
                wp_send_json_error( __( 'نوع التصدير غير صحيح', 'invitation-manager-pro' ) );
                return;
        }
        
        if ( $file_path ) {
            $upload_dir = wp_upload_dir();
            $file_url = str_replace( $upload_dir['path'], $upload_dir['url'], $file_path );
            wp_send_json_success( array( 'url' => $file_url ) );
        } else {
            wp_send_json_error( __( 'فشل في تصدير البيانات', 'invitation-manager-pro' ) );
        }
    }

    /**
     * Set screen option.
     *
     * @param mixed  $status Screen option value.
     * @param string $option Option name.
     * @param mixed  $value  Option value.
     * @return mixed
     */
    public function set_screen_option( $status, $option, $value ) {
        if ( strpos( $option, 'impro_' ) === 0 ) {
            return $value;
        }
        return $status;
    }

    /**
     * Sanitize event form data.
     *
     * @param array $data Form data.
     * @return array Sanitized data.
     */
    private function sanitize_event_form_data( $data ) {
        return array(
            'name'                 => sanitize_text_field( $data['name'] ?? '' ),
            'event_date'           => sanitize_text_field( $data['event_date'] ?? '' ),
            'event_time'           => sanitize_text_field( $data['event_time'] ?? '' ),
            'venue'                => sanitize_text_field( $data['venue'] ?? '' ),
            'address'              => sanitize_textarea_field( $data['address'] ?? '' ),
            'description'          => sanitize_textarea_field( $data['description'] ?? '' ),
            'invitation_image_url' => esc_url_raw( $data['invitation_image_url'] ?? '' ),
            'invitation_text'      => wp_kses_post( $data['invitation_text'] ?? '' ),
            'location_details'     => sanitize_textarea_field( $data['location_details'] ?? '' ),
            'contact_info'         => sanitize_text_field( $data['contact_info'] ?? '' )
        );
    }

    /**
     * Sanitize guest form data.
     *
     * @param array $data Form data.
     * @return array Sanitized data.
     */
    private function sanitize_guest_form_data( $data ) {
        return array(
            'name'              => sanitize_text_field( $data['name'] ?? '' ),
            'email'             => sanitize_email( $data['email'] ?? '' ),
            'phone'             => sanitize_text_field( $data['phone'] ?? '' ),
            'category'          => sanitize_text_field( $data['category'] ?? '' ),
            'plus_one_allowed'  => isset( $data['plus_one_allowed'] ) ? 1 : 0,
            'gender'            => sanitize_text_field( $data['gender'] ?? '' ),
            'age_range'         => sanitize_text_field( $data['age_range'] ?? '' ),
            'relationship'      => sanitize_text_field( $data['relationship'] ?? '' )
        );
    }

    /**
     * Sanitize settings data.
     *
     * @param array $data Form data.
     * @return array Sanitized data.
     */
    private function sanitize_settings_data( $data ) {
        return array(
            'impro_enable_guest_comments'   => isset( $data['enable_guest_comments'] ) ? 1 : 0,
            'impro_enable_plus_one'         => isset( $data['enable_plus_one'] ) ? 1 : 0,
            'impro_default_guests_limit'    => intval( $data['default_guests_limit'] ?? 200 ),
            'impro_invitation_expiry'       => intval( $data['invitation_expiry'] ?? 30 ),
            'impro_enable_email'            => isset( $data['enable_email'] ) ? 1 : 0,
            'impro_email_subject'           => sanitize_text_field( $data['email_subject'] ?? '' ),
            'impro_email_template'          => wp_kses_post( $data['email_template'] ?? '' ),
            'impro_notification_emails'     => sanitize_email( $data['notification_emails'] ?? '' ),
            'impro_qr_code_size'           => intval( $data['qr_code_size'] ?? 200 ),
            'impro_enable_qr_codes'        => isset( $data['enable_qr_codes'] ) ? 1 : 0
        );
    }
}






    /**
     * AJAX create guest.
     */
    public function ajax_create_guest() {
        check_ajax_referer( 'impro_admin_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_guests' ) ) {
            wp_send_json_error( __( 'غير مصرح لك بهذا الإجراء', 'invitation-manager-pro' ) );
        }
        $guest_data = $this->sanitize_guest_form_data( $_POST );
        $guest_manager = new IMPRO_Guest_Manager();
        $guest_id = $guest_manager->create_guest( $guest_data );
        if ( $guest_id ) {
            $guest = $guest_manager->get_guest( $guest_id );
            wp_send_json_success( array( 'message' => __( 'تم إضافة الضيف بنجاح', 'invitation-manager-pro' ), 'guest' => $guest ) );
        } else {
            wp_send_json_error( __( 'فشل في إضافة الضيف', 'invitation-manager-pro' ) );
        }
    }

    /**
     * AJAX update guest.
     */
    public function ajax_update_guest() {
        check_ajax_referer( 'impro_admin_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_guests' ) ) {
            wp_send_json_error( __( 'غير مصرح لك بهذا الإجراء', 'invitation-manager-pro' ) );
        }
        $guest_id = intval( $_POST['id'] );
        $guest_data = $this->sanitize_guest_form_data( $_POST );
        $guest_manager = new IMPRO_Guest_Manager();
        $result = $guest_manager->update_guest( $guest_id, $guest_data );
        if ( $result ) {
            $guest = $guest_manager->get_guest( $guest_id );
            wp_send_json_success( array( 'message' => __( 'تم تحديث الضيف بنجاح', 'invitation-manager-pro' ), 'guest' => $guest ) );
        } else {
            wp_send_json_error( __( 'فشل في تحديث الضيف', 'invitation-manager-pro' ) );
        }
    }

    /**
     * AJAX delete guest.
     */
    public function ajax_delete_guest() {
        check_ajax_referer( 'impro_admin_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_guests' ) ) {
            wp_send_json_error( __( 'غير مصرح لك بهذا الإجراء', 'invitation-manager-pro' ) );
        }
        $guest_id = intval( $_POST['id'] );
        $guest_manager = new IMPRO_Guest_Manager();
        $result = $guest_manager->delete_guest( $guest_id );
        if ( $result ) {
            wp_send_json_success( __( 'تم حذف الضيف بنجاح', 'invitation-manager-pro' ) );
        } else {
            wp_send_json_error( __( 'فشل في حذف الضيف', 'invitation-manager-pro' ) );
        }
    }

    /**
     * AJAX import guests.
     */
    public function ajax_import_guests() {
        check_ajax_referer( 'impro_admin_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_guests' ) ) {
            wp_send_json_error( __( 'غير مصرح لك بهذا الإجراء', 'invitation-manager-pro' ) );
        }

        if ( ! isset( $_FILES['guests_file'] ) || $_FILES['guests_file']['error'] !== UPLOAD_ERR_OK ) {
            wp_send_json_error( __( 'فشل في تحميل الملف', 'invitation-manager-pro' ) );
        }

        $overwrite_existing = isset( $_POST['overwrite_existing'] ) ? true : false;
        $guest_manager = new IMPRO_Guest_Manager();
        $result = $guest_manager->import_guests_from_csv( $_FILES['guests_file']['tmp_name'], $overwrite_existing );
        
        if ( $result['success'] ) {
            wp_send_json_success( array( 'message' => sprintf( __( 'تم استيراد %d ضيف بنجاح', 'invitation-manager-pro' ), $result['imported'] ) ) );
        } else {
            wp_send_json_error( array( 'message' => __( 'فشل في استيراد الضيوف', 'invitation-manager-pro' ), 'errors' => $result['errors'] ) );
        }
    }

    /**
     * AJAX create event.
     */
    public function ajax_create_event() {
        check_ajax_referer( 'impro_admin_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_events' ) ) {
            wp_send_json_error( __( 'غير مصرح لك بهذا الإجراء', 'invitation-manager-pro' ) );
        }
        $event_data = $this->sanitize_event_form_data( $_POST );
        $event_manager = new IMPRO_Event_Manager();
        $event_id = $event_manager->create_event( $event_data );
        if ( $event_id ) {
            $event = $event_manager->get_event( $event_id );
            wp_send_json_success( array( 'message' => __( 'تم إضافة المناسبة بنجاح', 'invitation-manager-pro' ), 'event' => $event ) );
        } else {
            wp_send_json_error( __( 'فشل في إضافة المناسبة', 'invitation-manager-pro' ) );
        }
    }

    /**
     * AJAX update event.
     */
    public function ajax_update_event() {
        check_ajax_referer( 'impro_admin_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_events' ) ) {
            wp_send_json_error( __( 'غير مصرح لك بهذا الإجراء', 'invitation-manager-pro' ) );
        }
        $event_id = intval( $_POST['id'] );
        $event_data = $this->sanitize_event_form_data( $_POST );
        $event_manager = new IMPRO_Event_Manager();
        $result = $event_manager->update_event( $event_id, $event_data );
        if ( $result ) {
            $event = $event_manager->get_event( $event_id );
            wp_send_json_success( array( 'message' => __( 'تم تحديث المناسبة بنجاح', 'invitation-manager-pro' ), 'event' => $event ) );
        } else {
            wp_send_json_error( __( 'فشل في تحديث المناسبة', 'invitation-manager-pro' ) );
        }
    }

    /**
     * AJAX delete event.
     */
    public function ajax_delete_event() {
        check_ajax_referer( 'impro_admin_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_events' ) ) {
            wp_send_json_error( __( 'غير مصرح لك بهذا الإجراء', 'invitation-manager-pro' ) );
        }
        $event_id = intval( $_POST['id'] );
        $event_manager = new IMPRO_Event_Manager();
        $result = $event_manager->delete_event( $event_id );
        if ( $result ) {
            wp_send_json_success( __( 'تم حذف المناسبة بنجاح', 'invitation-manager-pro' ) );
        } else {
            wp_send_json_error( __( 'فشل في حذف المناسبة', 'invitation-manager-pro' ) );
        }
    }

    /**
     * AJAX get guest data.
     */
    public function ajax_get_guest_data() {
        check_ajax_referer( 'impro_admin_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_guests' ) ) {
            wp_send_json_error( __( 'غير مصرح لك بهذا الإجراء', 'invitation-manager-pro' ) );
        }
        $guest_id = intval( $_POST['id'] );
        $guest_manager = new IMPRO_Guest_Manager();
        $guest = $guest_manager->get_guest( $guest_id );
        if ( $guest ) {
            wp_send_json_success( array( 'guest' => $guest ) );
        } else {
            wp_send_json_error( __( 'الضيف غير موجود', 'invitation-manager-pro' ) );
        }
    }

    /**
     * AJAX get event data.
     */
    public function ajax_get_event_data() {
        check_ajax_referer( 'impro_admin_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_events' ) ) {
            wp_send_json_error( __( 'غير مصرح لك بهذا الإجراء', 'invitation-manager-pro' ) );
        }
        $event_id = intval( $_POST['id'] );
        $event_manager = new IMPRO_Event_Manager();
        $event = $event_manager->get_event( $event_id );
        if ( $event ) {
            wp_send_json_success( array( 'event' => $event ) );
        } else {
            wp_send_json_error( __( 'المناسبة غير موجودة', 'invitation-manager-pro' ) );
        }
    }

    /**
     * AJAX save settings.
     */
    public function ajax_save_settings() {
        check_ajax_referer( 'impro_admin_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( __( 'غير مصرح لك بهذا الإجراء', 'invitation-manager-pro' ) );
        }
        $settings = $this->sanitize_settings_data( $_POST );
        foreach ( $settings as $key => $value ) {
            update_option( $key, $value );
        }
        wp_send_json_success( __( 'تم حفظ الإعدادات بنجاح', 'invitation-manager-pro' ) );
    }

    /**
     * AJAX update RSVP.
     */
    public function ajax_update_rsvp() {
        check_ajax_referer( 'impro_admin_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_invitations' ) ) {
            wp_send_json_error( __( 'غير مصرح لك بهذا الإجراء', 'invitation-manager-pro' ) );
        }
        $rsvp_id = intval( $_POST['id'] );
        $rsvp_data = array(
            'status' => sanitize_text_field( $_POST['status'] ),
            'plus_one_attending' => isset( $_POST['plus_one_attending'] ) ? 1 : 0,
            'plus_one_name' => sanitize_text_field( $_POST['plus_one_name'] ),
            'dietary_requirements' => sanitize_textarea_field( $_POST['dietary_requirements'] ),
        );
        $rsvp_manager = new IMPRO_RSVP_Manager();
        $result = $rsvp_manager->update_rsvp( $rsvp_id, $rsvp_data );
        if ( $result ) {
            wp_send_json_success( __( 'تم تحديث رد الحضور بنجاح', 'invitation-manager-pro' ) );
        } else {
            wp_send_json_error( __( 'فشل في تحديث رد الحضور', 'invitation-manager-pro' ) );
        }
    }

    /**
     * Handle admin actions.
     * Remove direct form submissions and rely on AJAX for CUD operations.
     */
    public function handle_admin_actions() {
        // No direct form submissions will be handled here for CUD operations.
        // All CUD operations will be handled via AJAX.
        // Only handle settings save if it's a direct form submission (for now).
        if ( isset( $_POST['impro_action'] ) && $_POST['impro_action'] === 'save_settings' && isset( $_POST['_wpnonce'] ) ) {
            $nonce = sanitize_text_field( $_POST['_wpnonce'] );
            if ( ! wp_verify_nonce( $nonce, 'impro_admin_action' ) ) {
                wp_die( __( 'فشل في التحقق من الأمان', 'invitation-manager-pro' ) );
            }
            $this->handle_save_settings();
        }
    }

    /**
     * Sanitize event form data.
     *
     * @param array $data Form data.
     * @return array Sanitized data.
     */
    private function sanitize_event_form_data( $data ) {
        return array(
            'name'                 => sanitize_text_field( $data['name'] ?? '' ),
            'date_time'            => sanitize_text_field( $data['date_time'] ?? '' ), // Changed from event_date and event_time
            'venue'                => sanitize_text_field( $data['venue'] ?? '' ),
            'address'              => sanitize_textarea_field( $data['address'] ?? '' ),
            'description'          => sanitize_textarea_field( $data['description'] ?? '' ),
            'invitation_image_url' => esc_url_raw( $data['invitation_image_url'] ?? '' ),
            'invitation_text'      => wp_kses_post( $data['invitation_text'] ?? '' ),
            'location_details'     => sanitize_textarea_field( $data['location_details'] ?? '' ),
            'contact_info'         => sanitize_text_field( $data['contact_info'] ?? '' )
        );
    }

    /**
     * Sanitize guest form data.
     *
     * @param array $data Form data.
     * @return array Sanitized data.
     */
    private function sanitize_guest_form_data( $data ) {
        return array(
            'name'              => sanitize_text_field( $data['name'] ?? '' ),
            'email'             => sanitize_email( $data['email'] ?? '' ),
            'phone'             => sanitize_text_field( $data['phone'] ?? '' ),
            'category'          => sanitize_text_field( $data['category'] ?? '' ),
            'plus_one_allowed'  => isset( $data['plus_one_allowed'] ) ? 1 : 0,
            'gender'            => sanitize_text_field( $data['gender'] ?? '' ),
            'age_range'         => sanitize_text_field( $data['age_range'] ?? '' ),
            'relationship'      => sanitize_text_field( $data['relationship'] ?? '' )
        );
    }

    /**
     * Sanitize settings data.
     *
     * @param array $data Form data.
     * @return array Sanitized data.
     */
    private function sanitize_settings_data( $data ) {
        return array(
            'impro_enable_guest_comments'   => isset( $data['enable_guest_comments'] ) ? 1 : 0,
            'impro_enable_plus_one'         => isset( $data['enable_plus_one'] ) ? 1 : 0,
            'impro_default_guests_limit'    => intval( $data['default_guests_limit'] ?? 200 ),
            'impro_invitation_expiry'       => intval( $data['invitation_expiry'] ?? 30 ),
            'impro_enable_email'            => isset( $data['enable_email'] ) ? 1 : 0,
            'impro_email_subject'           => sanitize_text_field( $data['email_subject'] ?? '' ),
            'impro_email_template'          => wp_kses_post( $data['email_template'] ?? '' ),
            'impro_notification_emails'     => sanitize_email( $data['notification_emails'] ?? '' ),
            'impro_qr_code_size'           => intval( $data['qr_code_size'] ?? 200 ),
            'impro_enable_qr_codes'        => isset( $data['enable_qr_codes'] ) ? 1 : 0
        );
    }

}




    /**
     * AJAX filter events.
     */
    public function ajax_filter_events() {
        check_ajax_referer( 'impro_admin_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_events' ) ) {
            wp_send_json_error( __( 'غير مصرح لك بهذا الإجراء', 'invitation-manager-pro' ) );
        }

        $event_manager = new IMPRO_Event_Manager();
        $args = array(
            'search' => sanitize_text_field( $_POST['search'] ?? '' ),
            'status' => sanitize_text_field( $_POST['status'] ?? 'all' ),
            'orderby' => sanitize_text_field( $_POST['orderby'] ?? 'event_date' ),
            'order' => sanitize_text_field( $_POST['order'] ?? 'DESC' ),
            'limit' => intval( $_POST['limit'] ?? 0 ),
            'offset' => intval( $_POST['offset'] ?? 0 ),
        );

        $events = $event_manager->get_events( $args );
        wp_send_json_success( array( 'events' => $events ) );
    }

    /**
     * AJAX filter guests.
     */
    public function ajax_filter_guests() {
        check_ajax_referer( 'impro_admin_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_guests' ) ) {
            wp_send_json_error( __( 'غير مصرح لك بهذا الإجراء', 'invitation-manager-pro' ) );
        }

        $guest_manager = new IMPRO_Guest_Manager();
        $args = array(
            'search' => sanitize_text_field( $_POST['search'] ?? '' ),
            'category' => sanitize_text_field( $_POST['category'] ?? '' ),
            'orderby' => sanitize_text_field( $_POST['orderby'] ?? 'name' ),
            'order' => sanitize_text_field( $_POST['order'] ?? 'ASC' ),
            'limit' => intval( $_POST['limit'] ?? 0 ),
            'offset' => intval( $_POST['offset'] ?? 0 ),
        );

        $guests = $guest_manager->get_guests( $args );
        wp_send_json_success( array( 'guests' => $guests ) );
    }

    /**
     * AJAX filter invitations.
     */
    public function ajax_filter_invitations() {
        check_ajax_referer( 'impro_admin_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_invitations' ) ) {
            wp_send_json_error( __( 'غير مصرح لك بهذا الإجراء', 'invitation-manager-pro' ) );
        }

        $invitation_manager = new IMPRO_Invitation_Manager();
        $args = array(
            'search' => sanitize_text_field( $_POST['search'] ?? '' ),
            'event_id' => intval( $_POST['event_id'] ?? 0 ),
            'guest_id' => intval( $_POST['guest_id'] ?? 0 ),
            'status' => sanitize_text_field( $_POST['status'] ?? 'all' ),
            'orderby' => sanitize_text_field( $_POST['orderby'] ?? 'created_at' ),
            'order' => sanitize_text_field( $_POST['order'] ?? 'DESC' ),
            'limit' => intval( $_POST['limit'] ?? 0 ),
            'offset' => intval( $_POST['offset'] ?? 0 ),
        );

        $invitations = $invitation_manager->get_invitations( $args );
        wp_send_json_success( array( 'invitations' => $invitations ) );
    }

    /**
     * AJAX filter rsvps.
     */
    public function ajax_filter_rsvps() {
        check_ajax_referer( 'impro_admin_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_invitations' ) ) {
            wp_send_json_error( __( 'غير مصرح لك بهذا الإجراء', 'invitation-manager-pro' ) );
        }

        $rsvp_manager = new IMPRO_RSVP_Manager();
        $args = array(
            'search' => sanitize_text_field( $_POST['search'] ?? '' ),
            'event_id' => intval( $_POST['event_id'] ?? 0 ),
            'guest_id' => intval( $_POST['guest_id'] ?? 0 ),
            'status' => sanitize_text_field( $_POST['status'] ?? 'all' ),
            'orderby' => sanitize_text_field( $_POST['orderby'] ?? 'response_date' ),
            'order' => sanitize_text_field( $_POST['order'] ?? 'DESC' ),
            'limit' => intval( $_POST['limit'] ?? 0 ),
            'offset' => intval( $_POST['offset'] ?? 0 ),
        );

        $rsvps = $rsvp_manager->get_rsvps( $args );
        wp_send_json_success( array( 'rsvps' => $rsvps ) );
    }



