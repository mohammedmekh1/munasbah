<?php
/**
 * Guest form page.
 *
 * @package Invitation_Manager_Pro
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

$guest = isset( $guest ) ? $guest : null;
$is_edit = (bool) $guest;

$page_title = $is_edit ? __( 'تعديل ضيف', 'invitation-manager-pro' ) : __( 'إضافة ضيف جديد', 'invitation-manager-pro' );
$submit_button_text = $is_edit ? __( 'تحديث الضيف', 'invitation-manager-pro' ) : __( 'إضافة الضيف', 'invitation-manager-pro' );
$action = $is_edit ? 'update_guest' : 'create_guest';

?>

<div class="wrap im-guest-form-page">
    <div class="im-page-header">
        <h1 class="im-page-title"><span class="im-icon">👤</span><?php echo esc_html( $page_title ); ?></h1>
    </div>

    <form id="im-guest-form">
        <input type="hidden" name="action" value="impro_save_guest">
        <?php wp_nonce_field( 'impro_save_guest_nonce', 'impro_nonce' ); ?>
        <?php if ( $is_edit ) : ?>
            <input type="hidden" name="guest_id" value="<?php echo esc_attr( $guest->id ); ?>">
        <?php endif; ?>

        <div class="im-form-section">
            <h2><?php _e( 'معلومات الضيف', 'invitation-manager-pro' ); ?></h2>
            <div class="im-form-group">
                <label for="im-guest-name"><?php _e( 'الاسم', 'invitation-manager-pro' ); ?></label>
                <input type="text" id="im-guest-name" name="name" value="<?php echo esc_attr( $guest ? $guest->name : '' ); ?>" required>
            </div>
            <div class="im-form-group">
                <label for="im-guest-email"><?php _e( 'البريد الإلكتروني', 'invitation-manager-pro' ); ?></label>
                <input type="email" id="im-guest-email" name="email" value="<?php echo esc_attr( $guest ? $guest->email : '' ); ?>">
            </div>
            <div class="im-form-group">
                <label for="im-guest-phone"><?php _e( 'رقم الهاتف', 'invitation-manager-pro' ); ?></label>
                <input type="text" id="im-guest-phone" name="phone" value="<?php echo esc_attr( $guest ? $guest->phone : '' ); ?>">
            </div>
            <div class="im-form-group">
                <label for="im-guest-category"><?php _e( 'الفئة', 'invitation-manager-pro' ); ?></label>
                <input type="text" id="im-guest-category" name="category" value="<?php echo esc_attr( $guest ? $guest->category : '' ); ?>">
            </div>
            <div class="im-form-group">
                <label for="im-plus-one-allowed"><?php _e( 'مسموح بمرافق', 'invitation-manager-pro' ); ?></label>
                <input type="checkbox" id="im-plus-one-allowed" name="plus_one_allowed" value="1" <?php checked( $guest ? $guest->plus_one_allowed : 0, 1 ); ?> >
            </div>
            <div class="im-form-group">
                <label for="im-guest-gender"><?php _e( 'الجنس', 'invitation-manager-pro' ); ?></label>
                <select id="im-guest-gender" name="gender">
                    <option value=""><?php _e( 'اختر', 'invitation-manager-pro' ); ?></option>
                    <option value="male" <?php selected( $guest ? $guest->gender : '', 'male' ); ?>><?php _e( 'ذكر', 'invitation-manager-pro' ); ?></option>
                    <option value="female" <?php selected( $guest ? $guest->gender : '', 'female' ); ?>><?php _e( 'أنثى', 'invitation-manager-pro' ); ?></option>
                </select>
            </div>
            <div class="im-form-group">
                <label for="im-guest-age-range"><?php _e( 'الفئة العمرية', 'invitation-manager-pro' ); ?></label>
                <input type="text" id="im-guest-age-range" name="age_range" value="<?php echo esc_attr( $guest ? $guest->age_range : '' ); ?>">
            </div>
            <div class="im-form-group">
                <label for="im-guest-relationship"><?php _e( 'العلاقة', 'invitation-manager-pro' ); ?></label>
                <input type="text" id="im-guest-relationship" name="relationship" value="<?php echo esc_attr( $guest ? $guest->relationship : '' ); ?>">
            </div>
        </div>

        <button type="submit" class="im-btn im-btn-primary"><?php echo esc_html( $submit_button_text ); ?></button>
    </form>
</div>


