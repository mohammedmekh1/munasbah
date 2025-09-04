<?php
/**
 * Guests list page.
 *
 * @package Invitation_Manager_Pro
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

$guest_manager = new IMPRO_Guest_Manager();

// Get current page number
$paged = isset( $_GET['paged'] ) ? absint( $_GET['paged'] ) : 1;
$per_page = 10; // Number of guests per page
$offset = ( $paged - 1 ) * $per_page;

// Get filter parameters
$search_query = isset( $_GET['s'] ) ? sanitize_text_field( $_GET['s'] ) : '';
$category_filter = isset( $_GET['guest_category'] ) ? sanitize_text_field( $_GET['guest_category'] ) : '';

$args = array(
    'limit'    => $per_page,
    'offset'   => $offset,
    'search'   => $search_query,
    'category' => $category_filter,
    'orderby'  => 'name',
    'order'    => 'ASC'
);

$guests = $guest_manager->get_guests( $args );

// Get total guests for pagination
$total_guests_args = array(
    'search'   => $search_query,
    'category' => $category_filter,
);
$total_guests = count( $guest_manager->get_guests( $total_guests_args ) ); // Get total count without limit/offset
$total_pages = ceil( $total_guests / $per_page );

$categories = $guest_manager->get_guest_categories();
?>

<div class="wrap im-guests-page">
    <div class="im-page-header">
        <h1 class="im-page-title"><span class="im-icon">👥</span><?php _e( 'إدارة الضيوف', 'invitation-manager-pro' ); ?></h1>
        <div class="im-actions-bar">
            <div class="im-filters">
                <form method="get" action="<?php echo admin_url( 'admin.php' ); ?>">
                    <input type="hidden" name="page" value="impro-guests">
                    <input type="search" name="s" placeholder="<?php _e( 'بحث عن ضيوف...', 'invitation-manager-pro' ); ?>" value="<?php echo esc_attr( $search_query ); ?>">
                    <select name="guest_category">
                        <option value="" <?php selected( $category_filter, '' ); ?>><?php _e( 'جميع الفئات', 'invitation-manager-pro' ); ?></option>
                        <?php foreach ( $categories as $category ) : ?>
                            <option value="<?php echo esc_attr( $category->category ); ?>" <?php selected( $category_filter, $category->category ); ?>><?php echo esc_html( $category->category ); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <input type="submit" class="im-btn" value="<?php _e( 'تصفية', 'invitation-manager-pro' ); ?>">
                </form>
            </div>
            <div class="im-actions">
                <button class="im-btn im-btn-secondary" id="im-import-guests">
                    <span class="dashicons dashicons-download"></span><?php _e( 'استيراد', 'invitation-manager-pro' ); ?>
                </button>
                <button class="im-btn im-btn-primary" id="im-add-guest-btn">
                    <span class="dashicons dashicons-plus"></span><?php _e( 'إضافة ضيف', 'invitation-manager-pro' ); ?>
                </button>
            </div>
        </div>
    </div>

    <div class="im-guests-grid" id="im-guests-grid">
        <?php if ( empty( $guests ) ) : ?>
            <div class="im-empty-state">
                <div class="im-empty-icon">👥</div>
                <h3><?php _e( 'لا يوجد ضيوف', 'invitation-manager-pro' ); ?></h3>
                <p><?php _e( 'لم يتم العثور على ضيوف تطابق معايير البحث أو التصفية.', 'invitation-manager-pro' ); ?></p>
            </div>
        <?php else : ?>
            <?php foreach ( $guests as $guest ) : ?>
                <div class="im-guest-item" data-guest-id="<?php echo $guest->id; ?>">
                    <div class="im-guest-info">
                        <h2 class="im-guest-name"><?php echo esc_html( $guest->name ); ?></h2>
                        <div class="im-guest-contact">
                            <?php if ( $guest->email ) : ?>
                                <span class="dashicons dashicons-email"></span> <?php echo esc_html( $guest->email ); ?><br>
                            <?php endif; ?>
                            <?php if ( $guest->phone ) : ?>
                                <span class="dashicons dashicons-phone"></span> <?php echo esc_html( $guest->phone ); ?>
                            <?php endif; ?>
                        </div>
                        <?php if ( $guest->category ) : ?>
                            <span class="im-guest-category"><?php echo esc_html( $guest->category ); ?></span>
                        <?php endif; ?>
                        <?php if ( $guest->plus_one_allowed ) : ?>
                            <span class="im-plus-one-allowed">
                                <span class="dashicons dashicons-plus-alt"></span> <?php _e( 'مسموح بالمرافق', 'invitation-manager-pro' ); ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    <div class="im-guest-actions">
                        <button class="im-btn im-btn-secondary edit-guest" data-guest-id="<?php echo $guest->id; ?>">
                            <span class="dashicons dashicons-edit"></span><?php _e( 'تعديل', 'invitation-manager-pro' ); ?>
                        </button>
                        <button class="im-btn im-btn-danger delete-guest" data-guest-id="<?php echo $guest->id; ?>">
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

    <!-- Guest Modal -->
    <div class="im-modal" id="im-guest-modal">
        <div class="im-modal-content">
            <div class="im-modal-header">
                <h2 id="im-modal-title"></h2>
                <span class="im-modal-close">&times;</span>
            </div>
            <div class="im-modal-body">
                <form id="im-guest-form">
                    <input type="hidden" name="id" id="im-guest-id">
                    <div class="im-form-group">
                        <label for="im-guest-name"><?php _e( 'الاسم', 'invitation-manager-pro' ); ?> <span style="color: red;">*</span></label>
                        <input type="text" id="im-guest-name" name="name" required>
                    </div>
                    <div class="im-form-group">
                        <label for="im-guest-email"><?php _e( 'البريد الإلكتروني', 'invitation-manager-pro' ); ?></label>
                        <input type="email" id="im-guest-email" name="email">
                    </div>
                    <div class="im-form-group">
                        <label for="im-guest-phone"><?php _e( 'الهاتف', 'invitation-manager-pro' ); ?></label>
                        <input type="text" id="im-guest-phone" name="phone">
                    </div>
                    <div class="im-form-group">
                        <label for="im-guest-category"><?php _e( 'الفئة', 'invitation-manager-pro' ); ?></label>
                        <input type="text" id="im-guest-category" name="category">
                    </div>
                    <div class="im-form-group">
                        <label>
                            <input type="checkbox" id="im-plus-one-allowed" name="plus_one_allowed">
                            <?php _e( 'مسموح بالمرافق', 'invitation-manager-pro' ); ?>
                        </label>
                    </div>
                    <div class="im-form-group">
                        <label for="im-guest-gender"><?php _e( 'الجنس', 'invitation-manager-pro' ); ?></label>
                        <select id="im-guest-gender" name="gender">
                            <option value=""><?php _e( 'اختر', 'invitation-manager-pro' ); ?></option>
                            <option value="male"><?php _e( 'ذكر', 'invitation-manager-pro' ); ?></option>
                            <option value="female"><?php _e( 'أنثى', 'invitation-manager-pro' ); ?></option>
                            <option value="other"><?php _e( 'أخرى', 'invitation-manager-pro' ); ?></option>
                        </select>
                    </div>
                    <div class="im-form-group">
                        <label for="im-guest-age-range"><?php _e( 'الفئة العمرية', 'invitation-manager-pro' ); ?></label>
                        <input type="text" id="im-guest-age-range" name="age_range">
                    </div>
                    <div class="im-form-group">
                        <label for="im-guest-relationship"><?php _e( 'العلاقة', 'invitation-manager-pro' ); ?></label>
                        <input type="text" id="im-guest-relationship" name="relationship">
                    </div>
                </form>
            </div>
            <div class="im-modal-footer">
                <button type="button" class="im-btn im-btn-secondary im-modal-close"><?php _e( 'إلغاء', 'invitation-manager-pro' ); ?></button>
                <button type="submit" form="im-guest-form" class="im-btn im-btn-primary"><?php _e( 'حفظ', 'invitation-manager-pro' ); ?></button>
            </div>
        </div>
    </div>

    <!-- Import Modal -->
    <div class="im-modal" id="im-import-modal">
        <div class="im-modal-content" style="max-width: 600px;">
            <div class="im-modal-header">
                <h2><?php _e( 'استيراد الضيوف', 'invitation-manager-pro' ); ?></h2>
                <span class="im-modal-close">&times;</span>
            </div>
            <div class="im-modal-body">
                <form id="im-import-form" enctype="multipart/form-data">
                    <div class="im-form-group">
                        <label for="im-guests-file"><?php _e( 'اختر ملف CSV', 'invitation-manager-pro' ); ?></label>
                        <input type="file" id="im-guests-file" name="guests_file" accept=".csv" required>
                        <p class="description">
                            <?php _e( 'يجب أن يحتوي الملف على الأعمدة التالية: name, email, phone, category, plus_one_allowed, gender, age_range, relationship', 'invitation-manager-pro' ); ?>
                        </p>
                    </div>
                    <div class="im-form-group">
                        <label>
                            <input type="checkbox" id="im-overwrite-existing" name="overwrite_existing">
                            <?php _e( 'استبدال البيانات الموجودة (إذا كان البريد الإلكتروني موجودًا)', 'invitation-manager-pro' ); ?>
                        </label>
                    </div>
                </form>
            </div>
            <div class="im-modal-footer">
                <button type="button" class="im-btn im-btn-secondary im-modal-close"><?php _e( 'إلغاء', 'invitation-manager-pro' ); ?></button>
                <button type="submit" form="im-import-form" class="im-btn im-btn-primary">
                    <?php _e( 'استيراد', 'invitation-manager-pro' ); ?> <span class="im-loading" style="display: none;"></span>
                </button>
            </div>
        </div>
    </div>
</div>


