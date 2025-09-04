<?php
/**
 * Statistics page.
 *
 * @package Invitation_Manager_Pro
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

$statistics = new IMPRO_Statistics();
$stats = $statistics->get_overall_statistics();

// Prepare data for Chart.js
$chart_data = [
    'invitation_status' => [
        'labels' => [__( 'مرسلة', 'invitation-manager-pro' ), __( 'مفتوحة', 'invitation-manager-pro' ), __( 'لم يتم الإرسال', 'invitation-manager-pro' )],
        'data'   => [
            $stats['invitations']['sent'] ?? 0,
            $stats['invitations']['opened'] ?? 0,
            ($stats['invitations']['total'] - ($stats['invitations']['sent'] ?? 0)) ?? 0 // Assuming not sent = total - sent
        ],
    ],
    'rsvp_status' => [
        'labels' => [__( 'مقبول', 'invitation-manager-pro' ), __( 'مرفوض', 'invitation-manager-pro' ), __( 'في الانتظار', 'invitation-manager-pro' )],
        'data'   => [
            $stats['rsvps']['accepted'] ?? 0,
            $stats['rsvps']['declined'] ?? 0,
            $stats['rsvps']['pending'] ?? 0,
        ],
    ],
    'guest_category' => [
        'labels' => array_keys($stats['guests']['categories'] ?? []), // Get category names
        'data'   => array_values($stats['guests']['categories'] ?? []), // Get guest counts per category
    ],
    'gender_distribution' => [
        'labels' => array_keys($stats['guests']['gender_distribution'] ?? []), // Get gender names
        'data'   => array_values($stats['guests']['gender_distribution'] ?? []), // Get guest counts per gender
    ],
    'age_range_distribution' => [
        'labels' => array_keys($stats['guests']['age_range_distribution'] ?? []), // Get age range names
        'data'   => array_values($stats['guests']['age_range_distribution'] ?? []), // Get guest counts per age range
    ],
    'relationship_distribution' => [
        'labels' => array_keys($stats['guests']['relationship_distribution'] ?? []), // Get relationship names
        'data'   => array_values($stats['guests']['relationship_distribution'] ?? []), // Get guest counts per relationship
    ],
];

// Localize script with chart data
wp_localize_script( 'impro-custom-admin-script', 'impro_chart_data', $chart_data );

?>

<div class="wrap im-statistics-page">
    <div class="im-page-header">
        <h1 class="im-page-title"><span class="im-icon">📊</span><?php _e( 'الإحصائيات', 'invitation-manager-pro' ); ?></h1>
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

    <div class="im-charts-grid">
        <div class="im-chart-card">
            <h3><?php _e( 'حالة الدعوات', 'invitation-manager-pro' ); ?></h3>
            <canvas id="im-invitation-status-chart"></canvas>
        </div>
        <div class="im-chart-card">
            <h3><?php _e( 'حالة ردود الحضور (RSVP)', 'invitation-manager-pro' ); ?></h3>
            <canvas id="im-rsvp-status-chart"></canvas>
        </div>
        <div class="im-chart-card">
            <h3><?php _e( 'الضيوف حسب الفئة', 'invitation-manager-pro' ); ?></h3>
            <canvas id="im-guest-category-chart"></canvas>
        </div>
        <div class="im-chart-card">
            <h3><?php _e( 'توزيع الضيوف حسب الجنس', 'invitation-manager-pro' ); ?></h3>
            <canvas id="im-gender-distribution-chart"></canvas>
        </div>
        <div class="im-chart-card">
            <h3><?php _e( 'توزيع الضيوف حسب الفئة العمرية', 'invitation-manager-pro' ); ?></h3>
            <canvas id="im-age-range-distribution-chart"></canvas>
        </div>
        <div class="im-chart-card">
            <h3><?php _e( 'توزيع الضيوف حسب العلاقة', 'invitation-manager-pro' ); ?></h3>
            <canvas id="im-relationship-distribution-chart"></canvas>
        </div>
    </div>

    <div class="im-detailed-reports">
        <h2><?php _e( 'تقارير مفصلة', 'invitation-manager-pro' ); ?></h2>
        <div class="im-reports-grid">
            <div class="im-report-card">
                <h3><?php _e( 'تقرير المناسبات', 'invitation-manager-pro' ); ?></h3>
                <p><?php _e( 'عرض تفاصيل المناسبات، بما في ذلك عدد المدعوين وحالة الدعوات.', 'invitation-manager-pro' ); ?></p>
                <a href="<?php echo admin_url( 'admin.php?page=impro-events' ); ?>" class="im-btn im-btn-primary"><?php _e( 'عرض التقرير', 'invitation-manager-pro' ); ?></a>
            </div>
            <div class="im-report-card">
                <h3><?php _e( 'تقرير المدعوين', 'invitation-manager-pro' ); ?></h3>
                <p><?php _e( 'عرض قائمة المدعوين، مع إمكانية التصفية حسب الفئة وحالة الدعوة.', 'invitation-manager-pro' ); ?></p>
                <a href="<?php echo admin_url( 'admin.php?page=impro-guests' ); ?>" class="im-btn im-btn-primary"><?php _e( 'عرض التقرير', 'invitation-manager-pro' ); ?></a>
            </div>
            <div class="im-report-card">
                <h3><?php _e( 'تقرير الدعوات', 'invitation-manager-pro' ); ?></h3>
                <p><?php _e( 'تتبع حالة الدعوات المرسلة، والمفتوحة، والتي لم يتم الرد عليها.', 'invitation-manager-pro' ); ?></p>
                <a href="<?php echo admin_url( 'admin.php?page=impro-invitations' ); ?>" class="im-btn im-btn-primary"><?php _e( 'عرض التقرير', 'invitation-manager-pro' ); ?></a>
            </div>
            <div class="im-report-card">
                <h3><?php _e( 'تقرير ردود الحضور', 'invitation-manager-pro' ); ?></h3>
                <p><?php _e( 'مراجعة ردود الحضور (RSVP) وتفاصيل المرافقين والمتطلبات الغذائية.', 'invitation-manager-pro' ); ?></p>
                <a href="<?php echo admin_url( 'admin.php?page=impro-rsvps' ); ?>" class="im-btn im-btn-primary"><?php _e( 'عرض التقرير', 'invitation-manager-pro' ); ?></a>
            </div>
        </div>
    </div>
</div>


