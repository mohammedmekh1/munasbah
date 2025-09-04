<?php
/**
 * RSVPs list page.
 *
 * @package Invitation_Manager_Pro
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

$rsvp_manager = new IMPRO_RSVP_Manager();
$event_manager = new IMPRO_Event_Manager();
$guest_manager = new IMPRO_Guest_Manager();

// Get current page number
$paged = isset( $_GET['paged'] ) ? absint( $_GET['paged'] ) : 1;
$per_page = 10; // Number of RSVPs per page
$offset = ( $paged - 1 ) * $per_page;

// Get filter parameters
$search_query = isset( $_GET['s'] ) ? sanitize_text_field( $_GET['s'] ) : '';
$event_filter = isset( $_GET['event_id'] ) ? intval( $_GET['event_id'] ) : 0;
$guest_filter = isset( $_GET['guest_id'] ) ? intval( $_GET['guest_id'] ) : 0;
$status_filter = isset( $_GET['rsvp_status'] ) ? sanitize_text_field( $_GET['rsvp_status'] ) : 'all';

$args = array(
    'limit'    => $per_page,
    'offset'   => $offset,
    'search'   => $search_query,
    'event_id' => $event_filter,
    'guest_id' => $guest_filter,
    'status'   => $status_filter,
    'orderby'  => 'response_date',
    'order'    => 'DESC'
);

$rsvps = $rsvp_manager->get_rsvps( $args );

// Get total RSVPs for pagination
$total_rsvps_args = array(
    'search'   => $search_query,
    'event_id' => $event_filter,
    'guest_id' => $guest_filter,
    'status'   => $status_filter,
);
$total_rsvps = count( $rsvp_manager->get_rsvps( $total_rsvps_args ) ); // Get total count without limit/offset
$total_pages = ceil( $total_rsvps / $per_page );

$all_events = $event_manager->get_events();
$all_guests = $guest_manager->get_guests();

// Get statistics based on current filters
$stats = $rsvp_manager->get_rsvps_statistics( $args );

?>

<div class="wrap im-rsvps-page">
    <div class="im-page-header">
        <h1 class="im-page-title"><span class="im-icon">✅</span><?php _e( 'ردود الحضور', 'invitation-manager-pro' ); ?></h1>
        <div class="im-actions-bar">
            <div class="im-filters">
                <form method="get" action="<?php echo admin_url( 'admin.php' ); ?>">
                    <input type="hidden" name="page" value="impro-rsvps">
                    <input type="search" name="s" placeholder="<?php _e( 'بحث عن ردود...', 'invitation-manager-pro' ); ?>" value="<?php echo esc_attr( $search_query ); ?>">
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
                    <select name="rsvp_status">
                        <option value="all" <?php selected( $status_filter, 'all' ); ?>><?php _e( 'جميع الحالات', 'invitation-manager-pro' ); ?></option>
                        <option value="pending" <?php selected( $status_filter, 'pending' ); ?>><?php _e( 'في الانتظار', 'invitation-manager-pro' ); ?></option>
                        <option value="accepted" <?php selected( $status_filter, 'accepted' ); ?>><?php _e( 'مقبول', 'invitation-manager-pro' ); ?></option>
                        <option value="declined" <?php selected( $status_filter, 'declined' ); ?>><?php _e( 'مرفوض', 'invitation-manager-pro' ); ?></option>
                    </select>
                    <input type="submit" class="im-btn" value="<?php _e( 'تصفية', 'invitation-manager-pro' ); ?>">
                </form>
            </div>
        </div>
    </div>

    <div class="im-stats-grid">
        <div class="im-stat-card">
            <span class="im-icon dashicons dashicons-yes"></span>
            <h3><?php _e( 'عدد الحضور', 'invitation-manager-pro' ); ?></h3>
            <p><?php echo esc_html( $stats['accepted'] ?? 0 ); ?></p>
        </div>
        <div class="im-stat-card">
            <span class="im-icon dashicons dashicons-no"></span>
            <h3><?php _e( 'عدد الرافضين', 'invitation-manager-pro' ); ?></h3>
            <p><?php echo esc_html( $stats['declined'] ?? 0 ); ?></p>
        </div>
        <div class="im-stat-card">
            <span class="im-icon dashicons dashicons-clock"></span>
            <h3><?php _e( 'في الانتظار', 'invitation-manager-pro' ); ?></h3>
            <p><?php echo esc_html( $stats['pending'] ?? 0 ); ?></p>
        </div>
        <div class="im-stat-card">
            <span class="im-icon dashicons dashicons-groups"></span>
            <h3><?php _e( 'إجمالي الردود', 'invitation-manager-pro' ); ?></h3>
            <p><?php echo esc_html( $stats['total'] ?? 0 ); ?></p>
        </div>
    </div>

    <div class="im-table-container">
        <table class="im-table">
            <thead>
                <tr>
                    <th><?php _e( 'الضيف', 'invitation-manager-pro' ); ?></th>
                    <th><?php _e( 'المناسبة', 'invitation-manager-pro' ); ?></th>
                    <th><?php _e( 'الحالة', 'invitation-manager-pro' ); ?></th>
                    <th><?php _e( 'المرافقون', 'invitation-manager-pro' ); ?></th>
                    <th><?php _e( 'ملاحظات', 'invitation-manager-pro' ); ?></th>
                    <th><?php _e( 'الإجراءات', 'invitation-manager-pro' ); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if ( empty( $rsvps ) ) : ?>
                    <tr>
                        <td colspan="6" class="im-empty-state">
                            <div class="im-empty-icon">✅</div>
                            <h3><?php _e( 'لا توجد ردود حضور', 'invitation-manager-pro' ); ?></h3>
                            <p><?php _e( 'لم يتم العثور على ردود حضور تطابق معايير البحث أو التصفية.', 'invitation-manager-pro' ); ?></p>
                        </td>
                    </tr>
                <?php else : ?>
                    <?php foreach ( $rsvps as $rsvp ) : ?>
                        <tr>
                            <td><?php echo esc_html( $rsvp->guest_name ); ?></td>
                            <td><?php echo esc_html( $rsvp->event_name ); ?></td>
                            <td><span class="im-status-badge im-status-<?php echo esc_attr( $rsvp->status ); ?>"><?php echo esc_html( $rsvp->status ); ?></span></td>
                            <td>
                                <?php if ( $rsvp->plus_one_attending ) : ?>
                                    <?php echo esc_html( $rsvp->plus_one_name ); ?>
                                <?php else : ?>
                                    <?php _e( 'لا يوجد', 'invitation-manager-pro' ); ?>
                                <?php endif; ?>
                            </td>
                            <td><?php echo esc_html( $rsvp->dietary_requirements ); ?></td>
                            <td>
                                <button class="im-btn im-btn-secondary im-btn-small edit-rsvp" data-rsvp-id="<?php echo $rsvp->id; ?>">
                                    <span class="dashicons dashicons-edit"></span><?php _e( 'تعديل', 'invitation-manager-pro' ); ?>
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

    <!-- RSVP Modal -->
    <div class="im-modal" id="im-rsvp-modal">
        <div class="im-modal-content">
            <div class="im-modal-header">
                <h2><?php _e( 'تعديل رد الحضور', 'invitation-manager-pro' ); ?></h2>
                <span class="im-modal-close">&times;</span>
            </div>
            <div class="im-modal-body">
                <form id="im-rsvp-form">
                    <input type="hidden" name="id" id="im-rsvp-id">
                    <div class="im-form-group">
                        <label for="im-rsvp-status"><?php _e( 'الحالة', 'invitation-manager-pro' ); ?></label>
                        <select id="im-rsvp-status" name="status">
                            <option value="pending"><?php _e( 'في الانتظار', 'invitation-manager-pro' ); ?></option>
                            <option value="accepted"><?php _e( 'مقبول', 'invitation-manager-pro' ); ?></option>
                            <option value="declined"><?php _e( 'مرفوض', 'invitation-manager-pro' ); ?></option>
                        </select>
                    </div>
                    <div class="im-form-group">
                        <label>
                            <input type="checkbox" id="im-plus-one-attending" name="plus_one_attending">
                            <?php _e( 'المرافق سيحضر', 'invitation-manager-pro' ); ?>
                        </label>
                    </div>
                    <div class="im-form-group">
                        <label for="im-plus-one-name"><?php _e( 'اسم المرافق', 'invitation-manager-pro' ); ?></label>
                        <input type="text" id="im-plus-one-name" name="plus_one_name">
                    </div>
                    <div class="im-form-group">
                        <label for="im-dietary-requirements"><?php _e( 'متطلبات غذائية', 'invitation-manager-pro' ); ?></label>
                        <textarea id="im-dietary-requirements" name="dietary_requirements"></textarea>
                    </div>
                </form>
            </div>
            <div class="im-modal-footer">
                <button type="button" class="im-btn im-btn-secondary im-modal-close"><?php _e( 'إلغاء', 'invitation-manager-pro' ); ?></button>
                <button type="submit" form="im-rsvp-form" class="im-btn im-btn-primary"><?php _e( 'حفظ', 'invitation-manager-pro' ); ?></button>
            </div>
        </div>
    </div>
</div>


