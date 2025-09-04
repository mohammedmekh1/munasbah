<?php
/**
 * Events list page.
 *
 * @package Invitation_Manager_Pro
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

$event_manager = new IMPRO_Event_Manager();

// Get current page number
$paged = isset( $_GET['paged'] ) ? absint( $_GET['paged'] ) : 1;
$per_page = 10; // Number of events per page
$offset = ( $paged - 1 ) * $per_page;

// Get filter parameters
$search_query = isset( $_GET['s'] ) ? sanitize_text_field( $_GET['s'] ) : '';
$status_filter = isset( $_GET['event_status'] ) ? sanitize_text_field( $_GET['event_status'] ) : 'all';

$args = array(
    'limit'  => $per_page,
    'offset' => $offset,
    'search' => $search_query,
    'status' => $status_filter,
    'orderby' => 'event_date',
    'order'   => 'DESC'
);

$events = $event_manager->get_events( $args );

// Get total events for pagination
$total_events_args = array(
    'search' => $search_query,
    'status' => $status_filter,
);
$total_events = count( $event_manager->get_events( $total_events_args ) ); // Get total count without limit/offset
$total_pages = ceil( $total_events / $per_page );

?>

<div class="wrap im-events-page">
    <div class="im-page-header">
        <h1 class="im-page-title"><span class="im-icon">📅</span><?php _e( 'إدارة المناسبات', 'invitation-manager-pro' ); ?></h1>
        <button class="im-btn im-btn-primary" id="im-add-event-btn">
            <span class="dashicons dashicons-plus"></span><?php _e( 'إضافة مناسبة جديدة', 'invitation-manager-pro' ); ?>
        </button>
    </div>

    <div class="im-filters">
        <form method="get" action="<?php echo admin_url( 'admin.php' ); ?>">
            <input type="hidden" name="page" value="impro-events">
            <input type="search" name="s" placeholder="<?php _e( 'بحث عن مناسبات...', 'invitation-manager-pro' ); ?>" value="<?php echo esc_attr( $search_query ); ?>">
            <select name="event_status">
                <option value="all" <?php selected( $status_filter, 'all' ); ?>><?php _e( 'كل المناسبات', 'invitation-manager-pro' ); ?></option>
                <option value="upcoming" <?php selected( $status_filter, 'upcoming' ); ?>><?php _e( 'المناسبات القادمة', 'invitation-manager-pro' ); ?></option>
                <option value="past" <?php selected( $status_filter, 'past' ); ?>><?php _e( 'المناسبات الماضية', 'invitation-manager-pro' ); ?></option>
            </select>
            <input type="submit" class="im-btn" value="<?php _e( 'تصفية', 'invitation-manager-pro' ); ?>">
        </form>
    </div>

    <div class="im-events-grid" id="im-events-grid">
        <?php if ( empty( $events ) ) : ?>
            <div class="im-empty-state">
                <div class="im-empty-icon">📅</div>
                <h3><?php _e( 'لا توجد مناسبات', 'invitation-manager-pro' ); ?></h3>
                <p><?php _e( 'لم يتم العثور على مناسبات تطابق معايير البحث أو التصفية.', 'invitation-manager-pro' ); ?></p>
            </div>
        <?php else : ?>
            <?php foreach ( $events as $event ) : 
                $event_date = new DateTime( $event->event_date . ' ' . $event->event_time );
                $formatted_date = $event_date->format( 'Y-m-d' );
                $formatted_time = $event_date->format( 'H:i' );
            ?>
                <div class="im-event-item" data-event-id="<?php echo $event->id; ?>">
                    <div class="im-event-info">
                        <h2 class="im-event-name"><?php echo esc_html( $event->name ); ?></h2>
                        <div class="im-event-details">
                            <span class="dashicons dashicons-calendar-alt"></span> <?php echo $formatted_date; ?>
                            <span class="dashicons dashicons-clock"></span> <?php echo $formatted_time; ?>
                        </div>
                        <div class="im-event-venue">
                            <span class="dashicons dashicons-location"></span> <?php echo esc_html( $event->venue ); ?>
                        </div>
                    </div>
                    <div class="im-event-actions">
                        <a href="<?php echo admin_url( 'admin.php?page=impro-events&action=view&event_id=' . $event->id ); ?>" class="im-btn im-btn-secondary">
                            <span class="dashicons dashicons-visibility"></span><?php _e( 'عرض', 'invitation-manager-pro' ); ?>
                        </a>
                        <button class="im-btn im-btn-secondary edit-event" data-event-id="<?php echo $event->id; ?>">
                            <span class="dashicons dashicons-edit"></span><?php _e( 'تعديل', 'invitation-manager-pro' ); ?>
                        </button>
                        <button class="im-btn im-btn-danger delete-event" data-event-id="<?php echo $event->id; ?>">
                            <span class="dashicons dashicons-trash"></span><?php _e( 'حذف', 'invitation-manager-pro' ); ?>
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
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

    <!-- Event Modal -->
    <div class="im-modal" id="im-event-modal">
        <div class="im-modal-content">
            <div class="im-modal-header">
                <h2 id="im-modal-title"></h2>
                <span class="im-modal-close">&times;</span>
            </div>
            <div class="im-modal-body">
                <form id="im-event-form">
                    <input type="hidden" name="id" id="im-event-id">
                    <div class="im-form-group">
                        <label for="im-event-name"><?php _e( 'اسم المناسبة', 'invitation-manager-pro' ); ?></label>
                        <input type="text" id="im-event-name" name="name" required>
                    </div>
                    <div class="im-form-group">
                        <label for="im-event-date"><?php _e( 'التاريخ', 'invitation-manager-pro' ); ?></label>
                        <input type="date" id="im-event-date" name="event_date" required>
                    </div>
                    <div class="im-form-group">
                        <label for="im-event-time"><?php _e( 'الوقت', 'invitation-manager-pro' ); ?></label>
                        <input type="time" id="im-event-time" name="event_time" required>
                    </div>
                    <div class="im-form-group">
                        <label for="im-event-venue"><?php _e( 'المكان', 'invitation-manager-pro' ); ?></label>
                        <input type="text" id="im-event-venue" name="venue" required>
                    </div>
                    <div class="im-form-group">
                        <label for="im-event-address"><?php _e( 'العنوان', 'invitation-manager-pro' ); ?></label>
                        <textarea id="im-event-address" name="address" rows="3"></textarea>
                    </div>
                    <div class="im-form-group">
                        <label for="im-event-description"><?php _e( 'الوصف', 'invitation-manager-pro' ); ?></label>
                        <textarea id="im-event-description" name="description" rows="5"></textarea>
                    </div>
                    <div class="im-form-group">
                        <label for="im-event-image"><?php _e( 'صورة الدعوة', 'invitation-manager-pro' ); ?></label>
                        <input type="text" id="im-event-image" name="invitation_image_url" class="im-image-url">
                        <button type="button" class="im-btn im-btn-secondary im-upload-image">
                            <span class="dashicons dashicons-upload"></span><?php _e( 'رفع صورة', 'invitation-manager-pro' ); ?>
                        </button>
                    </div>
                    <div class="im-form-group">
                        <label for="im-event-text"><?php _e( 'نص الدعوة', 'invitation-manager-pro' ); ?></label>
                        <textarea id="im-event-text" name="invitation_text" rows="5"></textarea>
                    </div>
                    <div class="im-form-group">
                        <label for="im-event-location-details"><?php _e( 'تفاصيل الموقع (خرائط جوجل، إلخ)', 'invitation-manager-pro' ); ?></label>
                        <textarea id="im-event-location-details" name="location_details" rows="3"></textarea>
                    </div>
                    <div class="im-form-group">
                        <label for="im-event-contact-info"><?php _e( 'معلومات الاتصال', 'invitation-manager-pro' ); ?></label>
                        <input type="text" id="im-event-contact-info" name="contact_info">
                    </div>
                </form>
            </div>
            <div class="im-modal-footer">
                <button type="button" class="im-btn im-btn-secondary im-modal-close"><?php _e( 'إلغاء', 'invitation-manager-pro' ); ?></button>
                <button type="submit" form="im-event-form" class="im-btn im-btn-primary" id="im-save-event-btn"><?php _e( 'حفظ', 'invitation-manager-pro' ); ?></button>
            </div>
        </div>
    </div>
</div>


