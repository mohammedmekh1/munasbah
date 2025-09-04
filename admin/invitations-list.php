<?php
/**
 * Invitations list page.
 *
 * @package Invitation_Manager_Pro
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

$invitation_manager = new IMPRO_Invitation_Manager();
$event_manager = new IMPRO_Event_Manager();
$guest_manager = new IMPRO_Guest_Manager();

// Get current page number
$paged = isset( $_GET['paged'] ) ? absint( $_GET['paged'] ) : 1;
$per_page = 10; // Number of invitations per page
$offset = ( $paged - 1 ) * $per_page;

// Get filter parameters
$search_query = isset( $_GET['s'] ) ? sanitize_text_field( $_GET['s'] ) : '';
$event_filter = isset( $_GET['event_id'] ) ? intval( $_GET['event_id'] ) : 0;
$guest_filter = isset( $_GET['guest_id'] ) ? intval( $_GET['guest_id'] ) : 0;
$status_filter = isset( $_GET['invitation_status'] ) ? sanitize_text_field( $_GET['invitation_status'] ) : 'all';

$args = array(
    'limit'    => $per_page,
    'offset'   => $offset,
    'search'   => $search_query,
    'event_id' => $event_filter,
    'guest_id' => $guest_filter,
    'status'   => $status_filter,
    'orderby'  => 'created_at',
    'order'    => 'DESC'
);

$invitations = $invitation_manager->get_invitations( $args );

// Get total invitations for pagination
$total_invitations_args = array(
    'search'   => $search_query,
    'event_id' => $event_filter,
    'guest_id' => $guest_filter,
    'status'   => $status_filter,
);
$total_invitations = count( $invitation_manager->get_invitations( $total_invitations_args ) ); // Get total count without limit/offset
$total_pages = ceil( $total_invitations / $per_page );

$all_events = $event_manager->get_events();
$all_guests = $guest_manager->get_guests();

?>

<div class="wrap im-invitations-page">
    <div class="im-page-header">
        <h1 class="im-page-title"><span class="im-icon">✉️</span><?php _e( 'إدارة الدعوات', 'invitation-manager-pro' ); ?></h1>
        <div class="im-actions-bar">
            <div class="im-filters">
                <form method="get" action="<?php echo admin_url( 'admin.php' ); ?>">
                    <input type="hidden" name="page" value="impro-invitations">
                    <input type="search" name="s" placeholder="<?php _e( 'بحث عن دعوات...', 'invitation-manager-pro' ); ?>" value="<?php echo esc_attr( $search_query ); ?>">
                    <select name="event_id">
                        <option value="" <?php selected( $event_filter, 0 ); ?>><?php _e( 'جميع المناسبات', 'invitation-manager-pro' ); ?></option>
                        <?php foreach ( $all_events as $event ) : ?>
                            <option value="<?php echo esc_attr( $event->id ); ?>" <?php selected( $event_filter, $event->id ); ?>><?php echo esc_html( $event->name ); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <select name="guest_id">
                        <option value="" <?php selected( $guest_filter, 0 ); ?>><?php _e( 'جميع المدعوين', 'invitation-manager-pro' ); ?></option>
                        <?php foreach ( $all_guests as $guest ) : ?>
                            <option value="<?php echo esc_attr( $guest->id ); ?>" <?php selected( $guest_filter, $guest->id ); ?>><?php echo esc_html( $guest->name ); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <select name="invitation_status">
                        <option value="all" <?php selected( $status_filter, 'all' ); ?>><?php _e( 'جميع الحالات', 'invitation-manager-pro' ); ?></option>
                        <option value="pending" <?php selected( $status_filter, 'pending' ); ?>><?php _e( 'معلقة', 'invitation-manager-pro' ); ?></option>
                        <option value="sent" <?php selected( $status_filter, 'sent' ); ?>><?php _e( 'مرسلة', 'invitation-manager-pro' ); ?></option>
                        <option value="opened" <?php selected( $status_filter, 'opened' ); ?>><?php _e( 'مفتوحة', 'invitation-manager-pro' ); ?></option>
                    </select>
                    <input type="submit" class="im-btn" value="<?php _e( 'تصفية', 'invitation-manager-pro' ); ?>">
                </form>
            </div>
            <div class="im-actions">
                <button class="im-btn im-btn-primary" id="im-create-invitation-btn">
                    <span class="dashicons dashicons-plus"></span><?php _e( 'إنشاء دعوة جديدة', 'invitation-manager-pro' ); ?>
                </button>
            </div>
        </div>
    </div>

    <div class="im-table-container">
        <table class="im-table">
            <thead>
                <tr>
                    <th><?php _e( 'المناسبة', 'invitation-manager-pro' ); ?></th>
                    <th><?php _e( 'الضيف', 'invitation-manager-pro' ); ?></th>
                    <th><?php _e( 'حالة الدعوة', 'invitation-manager-pro' ); ?></th>
                    <th><?php _e( 'تاريخ الإرسال', 'invitation-manager-pro' ); ?></th>
                    <th><?php _e( 'تاريخ الفتح', 'invitation-manager-pro' ); ?></th>
                    <th><?php _e( 'الإجراءات', 'invitation-manager-pro' ); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if ( empty( $invitations ) ) : ?>
                    <tr>
                        <td colspan="6" class="im-empty-state">
                            <div class="im-empty-icon">✉️</div>
                            <h3><?php _e( 'لا توجد دعوات', 'invitation-manager-pro' ); ?></h3>
                            <p><?php _e( 'لم يتم العثور على دعوات تطابق معايير البحث أو التصفية.', 'invitation-manager-pro' ); ?></p>
                        </td>
                    </tr>
                <?php else : ?>
                    <?php foreach ( $invitations as $invitation ) : ?>
                        <tr>
                            <td><?php echo esc_html( $invitation->event_name ); ?></td>
                            <td><?php echo esc_html( $invitation->guest_name ); ?></td>
                            <td><span class="im-status-badge im-status-<?php echo esc_attr( $invitation->status ); ?>"><?php echo esc_html( $invitation->status ); ?></span></td>
                            <td><?php echo $invitation->is_sent ? esc_html( $invitation->sent_at ) : __( 'لم ترسل بعد', 'invitation-manager-pro' ); ?></td>
                            <td><?php echo $invitation->is_opened ? esc_html( $invitation->opened_at ) : __( 'لم تفتح بعد', 'invitation-manager-pro' ); ?></td>
                            <td>
                                <button class="im-btn im-btn-secondary im-btn-small send-invitation" data-invitation-id="<?php echo $invitation->id; ?>">
                                    <span class="dashicons dashicons-email-alt"></span><?php _e( 'إرسال', 'invitation-manager-pro' ); ?>
                                </button>
                                <button class="im-btn im-btn-danger im-btn-small delete-invitation" data-invitation-id="<?php echo $invitation->id; ?>">
                                    <span class="dashicons dashicons-trash"></span><?php _e( 'حذف', 'invitation-manager-pro' ); ?>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if ( $total_pages > 1 ) : ?>
        <div class="im-pagination">
            <?php
            $pagination_args = array(
                'base'      => add_query_arg( 'paged', '%#%' ),
                'format'    => '',
                'total'     => $total_pages,
                'current'   => $paged,
                'show_all'  => false,
                'end_size'  => 1,
                'mid_size'  => 2,
                'prev_next' => true,
                'prev_text' => __( '&laquo; السابق', 'invitation-manager-pro' ),
                'next_text' => __( 'التالي &raquo;', 'invitation-manager-pro' ),
                'type'      => 'plain',
            );
            echo paginate_links( $pagination_args );
            ?>
        </div>
    <?php endif; ?>

    <!-- Invitation Modal -->
    <div class="im-modal" id="im-invitation-modal">
        <div class="im-modal-content">
            <div class="im-modal-header">
                <h2><?php _e( 'إنشاء دعوة جديدة', 'invitation-manager-pro' ); ?></h2>
                <span class="im-modal-close">&times;</span>
            </div>
            <div class="im-modal-body">
                <form id="im-invitation-form">
                    <input type="hidden" name="event_id" value="<?php echo esc_attr( $event_filter ); ?>">
                    <div class="im-form-group">
                        <label for="im-guest-select"><?php _e( 'اختر ضيفًا', 'invitation-manager-pro' ); ?></label>
                        <select id="im-guest-select" name="guest_id" required>
                            <option value=""><?php _e( 'اختر...', 'invitation-manager-pro' ); ?></option>
                            <?php
                            foreach ( $all_guests as $guest ) : ?>
                                <option value="<?php echo esc_attr( $guest->id ); ?>"><?php echo esc_html( $guest->name ); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </form>
            </div>
            <div class="im-modal-footer">
                <button type="button" class="im-btn im-btn-secondary im-modal-close"><?php _e( 'إلغاء', 'invitation-manager-pro' ); ?></button>
                <button type="submit" form="im-invitation-form" class="im-btn im-btn-primary"><?php _e( 'إنشاء', 'invitation-manager-pro' ); ?></button>
            </div>
        </div>
    </div>
</div>


