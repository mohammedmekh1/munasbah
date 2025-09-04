<?php
/**
 * Guests import page.
 *
 * @package Invitation_Manager_Pro
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

?>

<div class="wrap im-guests-import-page">
    <div class="im-page-header">
        <h1 class="im-page-title"><span class="im-icon">📥</span><?php _e( 'استيراد المدعوين', 'invitation-manager-pro' ); ?></h1>
    </div>

    <div class="im-card">
        <div class="im-card-header">
            <h2><?php _e( 'تعليمات الاستيراد', 'invitation-manager-pro' ); ?></h2>
        </div>
        <div class="im-card-body">
            <p><?php _e( 'يمكنك استيراد المدعوين من ملف CSV. يجب أن يحتوي الملف على الأعمدة التالية (بالترتيب):', 'invitation-manager-pro' ); ?></p>
            <ul>
                <li><strong><?php _e( 'الاسم', 'invitation-manager-pro' ); ?></strong> (<?php _e( 'مطلوب', 'invitation-manager-pro' ); ?>)</li>
                <li><strong><?php _e( 'البريد الإلكتروني', 'invitation-manager-pro' ); ?></strong></li>
                <li><strong><?php _e( 'رقم الهاتف', 'invitation-manager-pro' ); ?></strong></li>
                <li><strong><?php _e( 'الفئة', 'invitation-manager-pro' ); ?></strong></li>
                <li><strong><?php _e( 'مسموح بمرافق', 'invitation-manager-pro' ); ?></strong> (<?php _e( '0 أو 1', 'invitation-manager-pro' ); ?>)</li>
                <li><strong><?php _e( 'الجنس', 'invitation-manager-pro' ); ?></strong> (<?php _e( 'male أو female', 'invitation-manager-pro' ); ?>)</li>
                <li><strong><?php _e( 'الفئة العمرية', 'invitation-manager-pro' ); ?></strong></li>
                <li><strong><?php _e( 'العلاقة', 'invitation-manager-pro' ); ?></strong></li>
            </ul>
            <p><?php _e( 'مثال لصف واحد في ملف CSV:', 'invitation-manager-pro' ); ?><br>
            <code>محمد علي,mohamed.ali@example.com,0501234567,عائلة,1,male,30-40,أخ</code></p>
            <p><?php _e( 'تأكد من أن الملف بتنسيق UTF-8 لضمان عرض الأحرف العربية بشكل صحيح.', 'invitation-manager-pro' ); ?></p>
        </div>
    </div>

    <div class="im-card">
        <div class="im-card-header">
            <h2><?php _e( 'تحميل ملف CSV', 'invitation-manager-pro' ); ?></h2>
        </div>
        <div class="im-card-body">
            <form id="im-guest-import-form" enctype="multipart/form-data">
                <input type="hidden" name="action" value="impro_import_guests">
                <?php wp_nonce_field( 'impro_import_guests_nonce', 'impro_nonce' ); ?>

                <div class="im-form-group">
                    <label for="im-csv-file"><?php _e( 'اختر ملف CSV', 'invitation-manager-pro' ); ?></label>
                    <input type="file" id="im-csv-file" name="csv_file" accept=".csv" required>
                </div>

                <button type="submit" class="im-btn im-btn-primary"><?php _e( 'استيراد المدعوين', 'invitation-manager-pro' ); ?></button>
            </form>
        </div>
    </div>
</div>


