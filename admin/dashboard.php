<?php
/**
 * Admin dashboard page.
 *
 * @package Invitation_Manager_Pro
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

$statistics = new IMPRO_Statistics();
$stats = $statistics->get_overall_statistics();

?>

<div class="wrap im-dashboard-page">
    <div class="im-page-header">
        <h1 class="im-page-title"><span class="im-icon">🏠</span><?php _e( 'لوحة التحكم', 'invitation-manager-pro' ); ?></h1>
    </div>

    <div class="im-stats-grid">
        <div class="im-stat-card">
            <span class="im-icon dashicons dashicons-calendar-alt"></span>
            <h3><?php _e( 'إجمالي المناسبات', 'invitation-manager-pro' ); ?></h3>
            <p><?php echo esc_html( $stats['events']['total'] ?? 0 ); ?></p>
        </div>
        <div class="im-stat-card">
            <span class="im-icon dashicons dashicons-groups"></span>
            <h3><?php _e( 'إجمالي المدعوين', 'invitation-manager-pro' ); ?></h3>
            <p><?php echo esc_html( $stats['guests']['total'] ?? 0 ); ?></p>
        </div>
        <div class="im-stat-card">
            <span class="im-icon dashicons dashicons-email"></span>
            <h3><?php _e( 'إجمالي الدعوات', 'invitation-manager-pro' ); ?></h3>
            <p><?php echo esc_html( $stats['invitations']['total'] ?? 0 ); ?></p>
        </div>
        <div class="im-stat-card">
            <span class="im-icon dashicons dashicons-yes"></span>
            <h3><?php _e( 'إجمالي ردود الحضور', 'invitation-manager-pro' ); ?></h3>
            <p><?php echo esc_html( $stats['rsvps']['total'] ?? 0 ); ?></p>
        </div>
    </div>

    <div class="im-detailed-reports">
        <h2><?php _e( 'تقارير وإجراءات سريعة', 'invitation-manager-pro' ); ?></h2>
        <div class="im-reports-grid">
            <div class="im-report-card">
                <h3><?php _e( 'إدارة المناسبات', 'invitation-manager-pro' ); ?></h3>
                <p><?php _e( 'عرض وإدارة جميع المناسبات.', 'invitation-manager-pro' ); ?></p>
                <a href="<?php echo admin_url( 'admin.php?page=impro-events' ); ?>" class="im-btn im-btn-primary"><?php _e( 'عرض المناسبات', 'invitation-manager-pro' ); ?></a>
            </div>
            <div class="im-report-card">
                <h3><?php _e( 'إدارة المدعوين', 'invitation-manager-pro' ); ?></h3>
                <p><?php _e( 'عرض وإدارة جميع المدعوين.', 'invitation-manager-pro' ); ?></p>
                <a href="<?php echo admin_url( 'admin.php?page=impro-guests' ); ?>" class="im-btn im-btn-primary"><?php _e( 'عرض المدعوين', 'invitation-manager-pro' ); ?></a>
            </div>
            <div class="im-report-card">
                <h3><?php _e( 'إدارة الدعوات', 'invitation-manager-pro' ); ?></h3>
                <p><?php _e( 'عرض وإدارة جميع الدعوات.', 'invitation-manager-pro' ); ?></p>
                <a href="<?php echo admin_url( 'admin.php?page=impro-invitations' ); ?>" class="im-btn im-btn-primary"><?php _e( 'عرض الدعوات', 'invitation-manager-pro' ); ?></a>
            </div>
            <div class="im-report-card">
                <h3><?php _e( 'إدارة ردود الحضور', 'invitation-manager-pro' ); ?></h3>
                <p><?php _e( 'عرض وإدارة جميع ردود الحضور.', 'invitation-manager-pro' ); ?></p>
                <a href="<?php echo admin_url( 'admin.php?page=impro-rsvps' ); ?>" class="im-btn im-btn-primary"><?php _e( 'عرض ردود الحضور', 'invitation-manager-pro' ); ?></a>
            </div>
            <div class="im-report-card">
                <h3><?php _e( 'الإحصائيات والتقارير', 'invitation-manager-pro' ); ?></h3>
                <p><?php _e( 'عرض إحصائيات مفصلة وتقارير شاملة.', 'invitation-manager-pro' ); ?></p>
                <a href="<?php echo admin_url( 'admin.php?page=impro-statistics' ); ?>" class="im-btn im-btn-primary"><?php _e( 'عرض الإحصائيات', 'invitation-manager-pro' ); ?></a>
            </div>
            <div class="im-report-card">
                <h3><?php _e( 'إعدادات الإضافة', 'invitation-manager-pro' ); ?></h3>
                <p><?php _e( 'تكوين إعدادات الإضافة العامة والبريد الإلكتروني.', 'invitation-manager-pro' ); ?></p>
                <a href="<?php echo admin_url( 'admin.php?page=impro-settings' ); ?>" class="im-btn im-btn-primary"><?php _e( 'عرض الإعدادات', 'invitation-manager-pro' ); ?></a>
            </div>
        </div>
    </div>
</div>

