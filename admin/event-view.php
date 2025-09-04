<?php
/**
 * Event view page.
 *
 * @package Invitation_Manager_Pro
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

$event = isset( $event ) ? $event : null;

if ( ! $event ) {
    echo '<div class="wrap"><h1>' . __( 'المناسبة غير موجودة', 'invitation-manager-pro' ) . '</h1></div>';
    return;
}

$event_manager = new IMPRO_Event_Manager();
$statistics = new IMPRO_Statistics();

$event_stats = $statistics->get_event_statistics( $event->id );

?>

<div class="wrap im-event-view-page">
    <div class="im-page-header">
        <h1 class="im-page-title"><span class="im-icon">👁️</span><?php _e( 'تفاصيل المناسبة', 'invitation-manager-pro' ); ?>: <?php echo esc_html( $event->name ); ?></h1>
        <div class="im-actions-bar">
            <a href="<?php echo admin_url( 'admin.php?page=impro-events&action=edit&event_id=' . $event->id ); ?>" class="im-btn im-btn-primary">
                <span class="dashicons dashicons-edit"></span><?php _e( 'تعديل المناسبة', 'invitation-manager-pro' ); ?>
            </a>
            <a href="<?php echo admin_url( 'admin.php?page=impro-events' ); ?>" class="im-btn im-btn-secondary">
                <span class="dashicons dashicons-arrow-left-alt"></span><?php _e( 'العودة إلى المناسبات', 'invitation-manager-pro' ); ?>
            </a>
        </div>
    </div>

    <div class="im-details-grid">
        <div class="im-details-card">
            <h2><?php _e( 'معلومات المناسبة', 'invitation-manager-pro' ); ?></h2>
            <p><strong><?php _e( 'التاريخ', 'invitation-manager-pro' ); ?>:</strong> <?php echo esc_html( $event->event_date ); ?></p>
            <p><strong><?php _e( 'الوقت', 'invitation-manager-pro' ); ?>:</strong> <?php echo esc_html( $event->event_time ); ?></p>
            <p><strong><?php _e( 'المكان', 'invitation-manager-pro' ); ?>:</strong> <?php echo esc_html( $event->venue ); ?></p>
            <p><strong><?php _e( 'العنوان', 'invitation-manager-pro' ); ?>:</strong> <?php echo esc_html( $event->address ); ?></p>
            <p><strong><?php _e( 'الوصف', 'invitation-manager-pro' ); ?>:</strong> <?php echo wp_kses_post( $event->description ); ?></p>
            <p><strong><?php _e( 'تفاصيل الموقع', 'invitation-manager-pro' ); ?>:</strong> <?php echo esc_html( $event->location_details ); ?></p>
            <p><strong><?php _e( 'معلومات الاتصال', 'invitation-manager-pro' ); ?>:</strong> <?php echo esc_html( $event->contact_info ); ?></p>
        </div>

        <div class="im-details-card">
            <h2><?php _e( 'صورة الدعوة', 'invitation-manager-pro' ); ?></h2>
            <?php if ( $event->invitation_image_url ) : ?>
                <img src="<?php echo esc_url( $event->invitation_image_url ); ?>" alt="<?php echo esc_attr( $event->name ); ?> Invitation Image" class="im-invitation-image">
            <?php else : ?>
                <p><?php _e( 'لا توجد صورة دعوة محددة.', 'invitation-manager-pro' ); ?></p>
            <?php endif; ?>
        </div>

        <div class="im-details-card im-full-width">
            <h2><?php _e( 'نص الدعوة', 'invitation-manager-pro' ); ?></h2>
            <div class="im-invitation-text-preview">
                <?php echo wp_kses_post( $event->invitation_text ); ?>
            </div>
        </div>

        <div class="im-details-card">
            <h2><?php _e( 'إحصائيات المناسبة', 'invitation-manager-pro' ); ?></h2>
            <p><strong><?php _e( 'إجمالي المدعوين', 'invitation-manager-pro' ); ?>:</strong> <?php echo esc_html( $event_stats['guests']['total'] ?? 0 ); ?></p>
            <p><strong><?php _e( 'إجمالي الدعوات', 'invitation-manager-pro' ); ?>:</strong> <?php echo esc_html( $event_stats['invitations']['total'] ?? 0 ); ?></p>
            <p><strong><?php _e( 'ردود الحضور (مقبول)', 'invitation-manager-pro' ); ?>:</strong> <?php echo esc_html( $event_stats['rsvps']['accepted'] ?? 0 ); ?></p>
            <p><strong><?php _e( 'ردود الحضور (مرفوض)', 'invitation-manager-pro' ); ?>:</strong> <?php echo esc_html( $event_stats['rsvps']['declined'] ?? 0 ); ?></p>
            <p><strong><?php _e( 'ردود الحضور (في الانتظار)', 'invitation-manager-pro' ); ?>:</strong> <?php echo esc_html( $event_stats['rsvps']['pending'] ?? 0 ); ?></p>
        </div>

        <div class="im-details-card">
            <h2><?php _e( 'إجراءات المناسبة', 'invitation-manager-pro' ); ?></h2>
            <ul class="im-action-list">
                <li><a href="<?php echo admin_url( 'admin.php?page=impro-invitations&event_id=' . $event->id ); ?>" class="im-btn im-btn-secondary"><?php _e( 'إدارة دعوات هذه المناسبة', 'invitation-manager-pro' ); ?></a></li>
                <li><a href="<?php echo admin_url( 'admin.php?page=impro-rsvps&event_id=' . $event->id ); ?>" class="im-btn im-btn-secondary"><?php _e( 'عرض ردود حضور هذه المناسبة', 'invitation-manager-pro' ); ?></a></li>
                <li><a href="<?php echo admin_url( 'admin.php?page=impro-guests&event_id=' . $event->id ); ?>" class="im-btn im-btn-secondary"><?php _e( 'عرض مدعوي هذه المناسبة', 'invitation-manager-pro' ); ?></a></li>
            </ul>
        </div>
    </div>
</div>


