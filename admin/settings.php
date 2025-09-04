<?php
/**
 * Settings page.
 *
 * @package Invitation_Manager_Pro
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

$settings = array(
    'impro_enable_guest_comments'   => get_option( 'impro_enable_guest_comments', 1 ),
    'impro_enable_plus_one'         => get_option( 'impro_enable_plus_one', 1 ),
    'impro_default_guests_limit'    => get_option( 'impro_default_guests_limit', 200 ),
    'impro_invitation_expiry'       => get_option( 'impro_invitation_expiry', 30 ),
    'impro_enable_email'            => get_option( 'impro_enable_email', 1 ),
    'impro_email_subject'           => get_option( 'impro_email_subject', __( 'دعوة خاصة لك!', 'invitation-manager-pro' ) ),
    'impro_email_template'          => get_option( 'impro_email_template', __( 'مرحباً [guest_name]، ندعوك لحضور [event_name] في [event_date].', 'invitation-manager-pro' ) ),
    'impro_notification_emails'     => get_option( 'impro_notification_emails', get_option( 'admin_email' ) ),
    'impro_qr_code_size'           => get_option( 'impro_qr_code_size', 200 ),
    'impro_enable_qr_codes'        => get_option( 'impro_enable_qr_codes', 1 ),
    'impro_enable_sms'             => get_option( 'impro_enable_sms', 0 ),
    'impro_sms_gateway_api_key'    => get_option( 'impro_sms_gateway_api_key', '' ),
    'impro_sms_template'           => get_option( 'impro_sms_template', __( 'مرحباً [guest_name]، ندعوك لحضور [event_name] في [event_date].', 'invitation-manager-pro' ) ),
    'impro_enable_social_sharing'  => get_option( 'impro_enable_social_sharing', 1 ),
    'impro_facebook_app_id'        => get_option( 'impro_facebook_app_id', '' ),
    'impro_twitter_handle'         => get_option( 'impro_twitter_handle', '' ),
    'impro_google_maps_api_key'    => get_option( 'impro_google_maps_api_key', '' ),
    'impro_enable_analytics'       => get_option( 'impro_enable_analytics', 1 ),
    'impro_google_analytics_id'    => get_option( 'impro_google_analytics_id', '' ),
    'impro_custom_css'             => get_option( 'impro_custom_css', '' ),
    'impro_custom_js'              => get_option( 'impro_custom_js', '' ),
);

?>

<div class="wrap im-settings-page">
    <div class="im-page-header">
        <h1 class="im-page-title"><span class="im-icon">⚙️</span><?php _e( 'إعدادات الإضافة', 'invitation-manager-pro' ); ?></h1>
    </div>

    <form id="im-settings-form">
        <div class="im-settings-section">
            <h2><?php _e( 'إعدادات عامة', 'invitation-manager-pro' ); ?></h2>
            <div class="im-form-group">
                <label for="im-enable-guest-comments"><?php _e( 'تمكين تعليقات المدعوين', 'invitation-manager-pro' ); ?></label>
                <input type="checkbox" id="im-enable-guest-comments" name="impro_enable_guest_comments" value="1" <?php checked( $settings['impro_enable_guest_comments'], 1 ); ?> >
            </div>
            <div class="im-form-group">
                <label for="im-enable-plus-one"><?php _e( 'تمكين خيار المرافق', 'invitation-manager-pro' ); ?></label>
                <input type="checkbox" id="im-enable-plus-one" name="impro_enable_plus_one" value="1" <?php checked( $settings['impro_enable_plus_one'], 1 ); ?> >
            </div>
            <div class="im-form-group">
                <label for="im-default-guests-limit"><?php _e( 'الحد الافتراضي للمدعوين', 'invitation-manager-pro' ); ?></label>
                <input type="number" id="im-default-guests-limit" name="impro_default_guests_limit" value="<?php echo esc_attr( $settings['impro_default_guests_limit'] ); ?>">
            </div>
            <div class="im-form-group">
                <label for="im-invitation-expiry"><?php _e( 'صلاحية الدعوة (بالأيام)', 'invitation-manager-pro' ); ?></label>
                <input type="number" id="im-invitation-expiry" name="impro_invitation_expiry" value="<?php echo esc_attr( $settings['impro_invitation_expiry'] ); ?>">
            </div>
        </div>

        <div class="im-settings-section">
            <h2><?php _e( 'إعدادات البريد الإلكتروني', 'invitation-manager-pro' ); ?></h2>
            <div class="im-form-group">
                <label for="im-enable-email"><?php _e( 'تمكين إرسال البريد الإلكتروني', 'invitation-manager-pro' ); ?></label>
                <input type="checkbox" id="im-enable-email" name="impro_enable_email" value="1" <?php checked( $settings['impro_enable_email'], 1 ); ?> >
            </div>
            <div class="im-form-group">
                <label for="im-email-subject"><?php _e( 'موضوع البريد الإلكتروني', 'invitation-manager-pro' ); ?></label>
                <input type="text" id="im-email-subject" name="impro_email_subject" value="<?php echo esc_attr( $settings['impro_email_subject'] ); ?>">
            </div>
            <div class="im-form-group">
                <label for="im-email-template"><?php _e( 'قالب البريد الإلكتروني', 'invitation-manager-pro' ); ?></label>
                <textarea id="im-email-template" name="impro_email_template" rows="5"><?php echo esc_textarea( $settings['impro_email_template'] ); ?></textarea>
                <p class="description"><?php _e( 'يمكنك استخدام المتغيرات التالية: [guest_name], [event_name], [event_date], [invitation_link]', 'invitation-manager-pro' ); ?></p>
            </div>
            <div class="im-form-group">
                <label for="im-notification-emails"><?php _e( 'رسائل البريد الإلكتروني للإشعارات', 'invitation-manager-pro' ); ?></label>
                <input type="email" id="im-notification-emails" name="impro_notification_emails" value="<?php echo esc_attr( $settings['impro_notification_emails'] ); ?>">
                <p class="description"><?php _e( 'أدخل عناوين بريد إلكتروني متعددة مفصولة بفواصل.', 'invitation-manager-pro' ); ?></p>
            </div>
        </div>

        <div class="im-settings-section">
            <h2><?php _e( 'إعدادات الرسائل القصيرة (SMS)', 'invitation-manager-pro' ); ?></h2>
            <div class="im-form-group">
                <label for="im-enable-sms"><?php _e( 'تمكين إرسال الرسائل القصيرة', 'invitation-manager-pro' ); ?></label>
                <input type="checkbox" id="im-enable-sms" name="impro_enable_sms" value="1" <?php checked( $settings['impro_enable_sms'], 1 ); ?> >
            </div>
            <div class="im-form-group">
                <label for="im-sms-gateway-api-key"><?php _e( 'مفتاح API لبوابة الرسائل القصيرة', 'invitation-manager-pro' ); ?></label>
                <input type="text" id="im-sms-gateway-api-key" name="impro_sms_gateway_api_key" value="<?php echo esc_attr( $settings['impro_sms_gateway_api_key'] ); ?>">
            </div>
            <div class="im-form-group">
                <label for="im-sms-template"><?php _e( 'قالب الرسائل القصيرة', 'invitation-manager-pro' ); ?></label>
                <textarea id="im-sms-template" name="impro_sms_template" rows="5"><?php echo esc_textarea( $settings['impro_sms_template'] ); ?></textarea>
                <p class="description"><?php _e( 'يمكنك استخدام المتغيرات التالية: [guest_name], [event_name], [event_date], [invitation_link]', 'invitation-manager-pro' ); ?></p>
            </div>
        </div>

        <div class="im-settings-section">
            <h2><?php _e( 'إعدادات رمز الاستجابة السريعة (QR Code)', 'invitation-manager-pro' ); ?></h2>
            <div class="im-form-group">
                <label for="im-enable-qr-codes"><?php _e( 'تمكين رموز QR', 'invitation-manager-pro' ); ?></label>
                <input type="checkbox" id="im-enable-qr-codes" name="impro_enable_qr_codes" value="1" <?php checked( $settings['impro_enable_qr_codes'], 1 ); ?> >
            </div>
            <div class="im-form-group">
                <label for="im-qr-code-size"><?php _e( 'حجم رمز QR (بالبكسل)', 'invitation-manager-pro' ); ?></label>
                <input type="number" id="im-qr-code-size" name="impro_qr_code_size" value="<?php echo esc_attr( $settings['impro_qr_code_size'] ); ?>">
            </div>
        </div>

        <div class="im-settings-section">
            <h2><?php _e( 'إعدادات المشاركة الاجتماعية', 'invitation-manager-pro' ); ?></h2>
            <div class="im-form-group">
                <label for="im-enable-social-sharing"><?php _e( 'تمكين المشاركة الاجتماعية', 'invitation-manager-pro' ); ?></label>
                <input type="checkbox" id="im-enable-social-sharing" name="impro_enable_social_sharing" value="1" <?php checked( $settings['impro_enable_social_sharing'], 1 ); ?> >
            </div>
            <div class="im-form-group">
                <label for="im-facebook-app-id"><?php _e( 'معرف تطبيق فيسبوك (App ID)', 'invitation-manager-pro' ); ?></label>
                <input type="text" id="im-facebook-app-id" name="impro_facebook_app_id" value="<?php echo esc_attr( $settings['impro_facebook_app_id'] ); ?>">
            </div>
            <div class="im-form-group">
                <label for="im-twitter-handle"><?php _e( 'معرف تويتر (Twitter Handle)', 'invitation-manager-pro' ); ?></label>
                <input type="text" id="im-twitter-handle" name="impro_twitter_handle" value="<?php echo esc_attr( $settings['impro_twitter_handle'] ); ?>">
            </div>
        </div>

        <div class="im-settings-section">
            <h2><?php _e( 'إعدادات الخرائط والتحليلات', 'invitation-manager-pro' ); ?></h2>
            <div class="im-form-group">
                <label for="im-google-maps-api-key"><?php _e( 'مفتاح API لخرائط جوجل', 'invitation-manager-pro' ); ?></label>
                <input type="text" id="im-google-maps-api-key" name="impro_google_maps_api_key" value="<?php echo esc_attr( $settings['impro_google_maps_api_key'] ); ?>">
            </div>
            <div class="im-form-group">
                <label for="im-enable-analytics"><?php _e( 'تمكين التحليلات', 'invitation-manager-pro' ); ?></label>
                <input type="checkbox" id="im-enable-analytics" name="impro_enable_analytics" value="1" <?php checked( $settings['impro_enable_analytics'], 1 ); ?> >
            </div>
            <div class="im-form-group">
                <label for="im-google-analytics-id"><?php _e( 'معرف جوجل أناليتكس (Google Analytics ID)', 'invitation-manager-pro' ); ?></label>
                <input type="text" id="im-google-analytics-id" name="impro_google_analytics_id" value="<?php echo esc_attr( $settings['impro_google_analytics_id'] ); ?>">
            </div>
        </div>

        <div class="im-settings-section">
            <h2><?php _e( 'إعدادات متقدمة', 'invitation-manager-pro' ); ?></h2>
            <div class="im-form-group">
                <label for="im-custom-css"><?php _e( 'CSS مخصص', 'invitation-manager-pro' ); ?></label>
                <textarea id="im-custom-css" name="impro_custom_css" rows="10"><?php echo esc_textarea( $settings['impro_custom_css'] ); ?></textarea>
                <p class="description"><?php _e( 'أضف CSS مخصصًا هنا لتغيير مظهر الإضافة.', 'invitation-manager-pro' ); ?></p>
            </div>
            <div class="im-form-group">
                <label for="im-custom-js"><?php _e( 'JavaScript مخصص', 'invitation-manager-pro' ); ?></label>
                <textarea id="im-custom-js" name="impro_custom_js" rows="10"><?php echo esc_textarea( $settings['impro_custom_js'] ); ?></textarea>
                <p class="description"><?php _e( 'أضف JavaScript مخصصًا هنا لتغيير سلوك الإضافة.', 'invitation-manager-pro' ); ?></p>
            </div>
        </div>

        <button type="submit" class="im-btn im-btn-primary"><?php _e( 'حفظ الإعدادات', 'invitation-manager-pro' ); ?></button>
    </form>
</div>


