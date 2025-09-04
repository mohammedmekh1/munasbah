<?php
/**
 * Event form page.
 *
 * @package Invitation_Manager_Pro
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

$event = isset( $event ) ? $event : null;
$is_edit = (bool) $event;

$page_title = $is_edit ? __( 'تعديل مناسبة', 'invitation-manager-pro' ) : __( 'إضافة مناسبة جديدة', 'invitation-manager-pro' );
$submit_button_text = $is_edit ? __( 'تحديث المناسبة', 'invitation-manager-pro' ) : __( 'إضافة المناسبة', 'invitation-manager-pro' );
$action = $is_edit ? 'update_event' : 'create_event';

?>

<div class="wrap im-event-form-page">
    <div class="im-page-header">
        <h1 class="im-page-title"><span class="im-icon">📝</span><?php echo esc_html( $page_title ); ?></h1>
    </div>

    <form id="im-event-form">
        <input type="hidden" name="action" value="impro_save_event">
        <?php wp_nonce_field( 'impro_save_event_nonce', 'impro_nonce' ); ?>
        <?php if ( $is_edit ) : ?>
            <input type="hidden" name="event_id" value="<?php echo esc_attr( $event->id ); ?>">
        <?php endif; ?>

        <div class="im-form-section">
            <h2><?php _e( 'معلومات المناسبة', 'invitation-manager-pro' ); ?></h2>
            <div class="im-form-group">
                <label for="im-event-name"><?php _e( 'اسم المناسبة', 'invitation-manager-pro' ); ?></label>
                <input type="text" id="im-event-name" name="name" value="<?php echo esc_attr( $event ? $event->name : '' ); ?>" required>
            </div>
            <div class="im-form-group">
                <label for="im-event-date"><?php _e( 'تاريخ المناسبة', 'invitation-manager-pro' ); ?></label>
                <input type="date" id="im-event-date" name="event_date" value="<?php echo esc_attr( $event ? $event->event_date : '' ); ?>" required>
            </div>
            <div class="im-form-group">
                <label for="im-event-time"><?php _e( 'وقت المناسبة', 'invitation-manager-pro' ); ?></label>
                <input type="time" id="im-event-time" name="event_time" value="<?php echo esc_attr( $event ? $event->event_time : '' ); ?>">
            </div>
            <div class="im-form-group">
                <label for="im-venue"><?php _e( 'المكان', 'invitation-manager-pro' ); ?></label>
                <input type="text" id="im-venue" name="venue" value="<?php echo esc_attr( $event ? $event->venue : '' ); ?>">
            </div>
            <div class="im-form-group">
                <label for="im-address"><?php _e( 'العنوان', 'invitation-manager-pro' ); ?></label>
                <textarea id="im-address" name="address" rows="3"><?php echo esc_textarea( $event ? $event->address : '' ); ?></textarea>
            </div>
            <div class="im-form-group">
                <label for="im-description"><?php _e( 'الوصف', 'invitation-manager-pro' ); ?></label>
                <textarea id="im-description" name="description" rows="5"><?php echo esc_textarea( $event ? $event->description : '' ); ?></textarea>
            </div>
        </div>

        <div class="im-form-section">
            <h2><?php _e( 'إعدادات الدعوة', 'invitation-manager-pro' ); ?></h2>
            <div class="im-form-group">
                <label for="im-invitation-image-url"><?php _e( 'رابط صورة الدعوة', 'invitation-manager-pro' ); ?></label>
                <div class="im-media-upload-field">
                    <input type="url" id="im-invitation-image-url" name="invitation_image_url" value="<?php echo esc_url( $event ? $event->invitation_image_url : '' ); ?>">
                    <button type="button" class="im-btn im-btn-secondary im-upload-media-button"><?php _e( 'اختيار صورة', 'invitation-manager-pro' ); ?></button>
                </div>
                <div class="im-image-preview">
                    <?php if ( $event && $event->invitation_image_url ) : ?>
                        <img src="<?php echo esc_url( $event->invitation_image_url ); ?>" style="max-width: 200px; height: auto;">
                    <?php endif; ?>
                </div>
            </div>
            <div class="im-form-group">
                <label for="im-invitation-text"><?php _e( 'نص الدعوة', 'invitation-manager-pro' ); ?></label>
                <?php wp_editor( $event ? $event->invitation_text : '', 'im-invitation-text', array( 'textarea_name' => 'invitation_text', 'textarea_rows' => 10 ) ); ?>
            </div>
            <div class="im-form-group">
                <label for="im-location-details"><?php _e( 'تفاصيل الموقع (خرائط، إلخ)', 'invitation-manager-pro' ); ?></label>
                <textarea id="im-location-details" name="location_details" rows="3"><?php echo esc_textarea( $event ? $event->location_details : '' ); ?></textarea>
            </div>
            <div class="im-form-group">
                <label for="im-contact-info"><?php _e( 'معلومات الاتصال', 'invitation-manager-pro' ); ?></label>
                <input type="text" id="im-contact-info" name="contact_info" value="<?php echo esc_attr( $event ? $event->contact_info : '' ); ?>">
            </div>
        </div>

        <button type="submit" class="im-btn im-btn-primary"><?php echo esc_html( $submit_button_text ); ?></button>
    </form>
</div>


