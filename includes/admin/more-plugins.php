<?php
defined( 'ABSPATH' ) || exit;

// Register Submenu Page
add_action( 'admin_menu', 'jh_disabled_register_more_plugins_page', 999 );
function jh_disabled_register_more_plugins_page() {
    add_submenu_page(
        'disabled-source-disabled-right-click-and-content-protection',
        __( 'Explore Extensions', 'disabled-source-disabled-right-click-and-content-protection' ),
        __( 'Explore Extensions', 'disabled-source-disabled-right-click-and-content-protection' ),
        'manage_options',
        'disabled-source-more-plugins',
        'jh_disabled_more_plugins_render'
    );
}

// Enqueue styles specifically for this page
add_action( 'admin_enqueue_scripts', 'jh_disabled_more_plugins_styles' );
function jh_disabled_more_plugins_styles( $hook ) {
    if ( strpos( $hook, 'disabled-source-more-plugins' ) !== false ) {
        wp_enqueue_style( 'jh-disabled-more-plugins-css', JH_URL . 'includes/admin/assets/css/more-plugins.css', array(), JH_VERSION );
    }
}

// Suppress foreign notices on this specific page
add_action( 'admin_head', 'jh_disabled_suppress_notices_on_more_plugins', 1 );
function jh_disabled_suppress_notices_on_more_plugins() {
    $screen = get_current_screen();
    if ( $screen && strpos( $screen->id, 'disabled-source-more-plugins' ) !== false ) {
        remove_all_actions( 'admin_notices' );
        remove_all_actions( 'all_admin_notices' );
        remove_all_actions( 'user_admin_notices' );
        remove_all_actions( 'network_admin_notices' );
    }
}

// Renderer function
function jh_disabled_more_plugins_render() {
    // List of recommended plugins by jahidcse
    $plugins = array(
        'notifex-order-alerts-upsells-for-woocommerce' => array(
            'name'        => __( 'Notifex Order Alerts & Upsells for WooCommerce', 'disabled-source-disabled-right-click-and-content-protection' ),
            'slug'        => 'notifex-order-alerts-upsells-for-woocommerce',
            'file'        => 'notifex-order-alerts-upsells-for-woocommerce.php',
            'description' => __( 'Send order alerts to Google Sheets, Slack or Webhooks, and add cart and checkout upsell popups.', 'disabled-source-disabled-right-click-and-content-protection' ),
            'category'    => 'WooCommerce',
            'icon_svg'    => '<svg class="plugin-icon-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path><path d="M12 2v2"></path><path d="m19 4-1 1"></path><path d="m5 4 1 1"></path></svg>',
            'gradient'    => 'linear-gradient(135deg, #f43f5e 0%, #fb7185 100%)',
            'features'    => array(
                __( 'Real-time Webhook & Slack alerts', 'disabled-source-disabled-right-click-and-content-protection' ),
                __( 'Direct integration with Google Sheets', 'disabled-source-disabled-right-click-and-content-protection' ),
            ),
            'wporg_url'   => 'https://wordpress.org/plugins/notifex-order-alerts-upsells-for-woocommerce/',
            'settings_url'=> admin_url( 'admin.php?page=wconu-settings' )
        ),
        'admin-login-url-change' => array(
            'name'        => __( 'Admin Login URL Change', 'disabled-source-disabled-right-click-and-content-protection' ),
            'slug'        => 'admin-login-url-change',
            'file'        => 'admin-login-url-change.php',
            'description' => __( 'Replace wp-admin and wp-login.php with a custom login URL to deter brute-force attacks.', 'disabled-source-disabled-right-click-and-content-protection' ),
            'category'    => 'Security',
            'icon_svg'    => '<svg class="plugin-icon-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>',
            'gradient'    => 'linear-gradient(135deg, #0284c7 0%, #38bdf8 100%)',
            'features'    => array(
                __( 'Rename wp-login.php & wp-admin', 'disabled-source-disabled-right-click-and-content-protection' ),
                __( 'Custom redirection for unauthorized access', 'disabled-source-disabled-right-click-and-content-protection' ),
            ),
            'wporg_url'   => 'https://wordpress.org/plugins/admin-login-url-change/',
            'settings_url'=> admin_url( 'admin.php?page=admin-login-url-change' )
        ),
        'html-tag-and-class-replace' => array(
            'name'        => __( 'HTML Tag and Class Replace', 'disabled-source-disabled-right-click-and-content-protection' ),
            'slug'        => 'html-tag-and-class-replace',
            'file'        => 'html-tag-and-class-replace.php',
            'description' => __( 'Change HTML tags and CSS classes across your website without touching any code.', 'disabled-source-disabled-right-click-and-content-protection' ),
            'category'    => 'Developer Tool',
            'icon_svg'    => '<svg class="plugin-icon-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"></polyline><polyline points="8 6 2 12 8 18"></polyline><line x1="14" y1="4" x2="10" y2="20"></line></svg>',
            'gradient'    => 'linear-gradient(135deg, #10b981 0%, #059669 100%)',
            'features'    => array(
                __( 'Replace any HTML tags dynamically', 'disabled-source-disabled-right-click-and-content-protection' ),
                __( 'Rename or swap CSS classes in bulk', 'disabled-source-disabled-right-click-and-content-protection' ),
            ),
            'wporg_url'   => 'https://wordpress.org/plugins/html-tag-and-class-replace/',
            'settings_url'=> admin_url( 'options-general.php?page=html-tag-and-class-replace' )
        ),
        'bookelvia' => array(
            'name'        => __( 'Bookelvia', 'disabled-source-disabled-right-click-and-content-protection' ),
            'slug'        => 'bookelvia',
            'file'        => 'bookelvia.php',
            'description' => __( 'Take appointments and sell event tickets on your website, with live availability.', 'disabled-source-disabled-right-click-and-content-protection' ),
            'category'    => 'Booking',
            'icon_svg'    => '<svg class="plugin-icon-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line><polyline points="9 16 11 18 15 14"></polyline></svg>',
            'gradient'    => 'linear-gradient(135deg, #4338ca 0%, #818cf8 100%)',
            'features'    => array(
                __( 'Appointments with staff & smart time slots', 'disabled-source-disabled-right-click-and-content-protection' ),
                __( 'Event tickets with one-click check-in', 'disabled-source-disabled-right-click-and-content-protection' ),
            ),
            'wporg_url'   => 'https://wordpress.org/plugins/bookelvia/',
            'settings_url'=> admin_url( 'admin.php?page=bookelvia' )
        ),
        'assisthub-checkout-failure-monitor' => array(
            'name'        => __( 'Assisthub Checkout Failure Monitor', 'disabled-source-disabled-right-click-and-content-protection' ),
            'slug'        => 'assisthub-checkout-failure-monitor',
            'file'        => 'assisthub-checkout-failure-monitor.php',
            'description' => __( 'Track failed orders, payment failures and checkout errors, and get alerts when they spike.', 'disabled-source-disabled-right-click-and-content-protection' ),
            'category'    => 'WooCommerce',
            'icon_svg'    => '<svg class="plugin-icon-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>',
            'gradient'    => 'linear-gradient(135deg, #7c3aed 0%, #a78bfa 100%)',
            'features'    => array(
                __( 'Failed order & payment tracking', 'disabled-source-disabled-right-click-and-content-protection' ),
                __( 'Success & failure rates for each gateway', 'disabled-source-disabled-right-click-and-content-protection' ),
            ),
            'wporg_url'   => 'https://wordpress.org/plugins/assisthub-checkout-failure-monitor/',
            'settings_url'=> admin_url( 'admin.php?page=cmfwc-monitor' )
        ),
        'lazy-load-images-and-background-images' => array(
            'name'        => __( 'Lazy load images and background images', 'disabled-source-disabled-right-click-and-content-protection' ),
            'slug'        => 'lazy-load-images-and-background-images',
            'file'        => 'background-and-image-lazy-load.php',
            'description' => __( 'Delay off-screen images, backgrounds and iframes until visitors scroll near them.', 'disabled-source-disabled-right-click-and-content-protection' ),
            'category'    => 'Performance',
            'icon_svg'    => '<svg class="plugin-icon-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>',
            'gradient'    => 'linear-gradient(135deg, #2563eb 0%, #60a5fa 100%)',
            'features'    => array(
                __( 'Lazy load images, backgrounds & iframes', 'disabled-source-disabled-right-click-and-content-protection' ),
                __( 'Works with Elementor & the block editor', 'disabled-source-disabled-right-click-and-content-protection' ),
            ),
            'wporg_url'   => 'https://wordpress.org/plugins/lazy-load-images-and-background-images/',
            'settings_url'=> admin_url( 'admin.php?page=bgimglazy' )
        ),
        'twinpost' => array(
            'name'        => __( 'Twinpost – Duplicate Posts, Pages & CPTs', 'disabled-source-disabled-right-click-and-content-protection' ),
            'slug'        => 'twinpost',
            'file'        => 'twinpost.php',
            'description' => __( 'Duplicate posts, pages and custom post types in one click, in bulk or from the editor.', 'disabled-source-disabled-right-click-and-content-protection' ),
            'category'    => 'Productivity',
            'icon_svg'    => '<svg class="plugin-icon-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>',
            'gradient'    => 'linear-gradient(135deg, #0d9488 0%, #3b82f6 100%)',
            'features'    => array(
                __( 'One-click duplicate from the post list', 'disabled-source-disabled-right-click-and-content-protection' ),
                __( 'Bulk duplicate with a progress bar', 'disabled-source-disabled-right-click-and-content-protection' ),
            ),
            'wporg_url'   => 'https://wordpress.org/plugins/twinpost/',
            'settings_url'=> admin_url( 'options-general.php?page=twinpost' )
        ),
    );

    // Make sure plugin.php is loaded
    include_once ABSPATH . 'wp-admin/includes/plugin.php';
    ?>
    <div class="wrap jh-more-plugins-wrap">
        <h2 style="display: none;"></h2>
        <div class="wp-header-end" style="display: none;"></div>
        <div class="jh-more-plugins-header">
            <div class="jh-header-content">
                <h1><?php esc_html_e('Expand Your WordPress Capabilities', 'disabled-source-disabled-right-click-and-content-protection' ); ?></h1>
                <p><?php esc_html_e('More free plugins from the same developer for bookings, WooCommerce, security and speed.', 'disabled-source-disabled-right-click-and-content-protection' ); ?></p>
            </div>
        </div>

        <div class="jh-plugins-grid">
            <?php
            foreach ( $plugins as $slug => $data ) {
                $plugin_path = $slug . '/' . $data['file'];
                $is_installed = file_exists( WP_PLUGIN_DIR . '/' . $plugin_path );
                $is_active = $is_installed && is_plugin_active( $plugin_path );
                
                // Action URLs
                if ( ! $is_installed ) {
                    $action_url = wp_nonce_url( self_admin_url( 'update.php?action=install-plugin&plugin=' . $slug ), 'install-plugin_' . $slug );
                    $btn_text = __( 'Install Plugin', 'disabled-source-disabled-right-click-and-content-protection' );
                    $btn_class = 'jh-btn-install';
                    $status_label = __( 'Not Installed', 'disabled-source-disabled-right-click-and-content-protection' );
                    $status_class = 'jh-status-not-installed';
                } elseif ( ! $is_active ) {
                    $action_url = wp_nonce_url( self_admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( $plugin_path ) ), 'activate-plugin_' . $plugin_path );
                    $btn_text = __( 'Activate Now', 'disabled-source-disabled-right-click-and-content-protection' );
                    $btn_class = 'jh-btn-activate';
                    $status_label = __( 'Inactive', 'disabled-source-disabled-right-click-and-content-protection' );
                    $status_class = 'jh-status-inactive';
                } else {
                    $action_url = $data['settings_url'];
                    $btn_text = __( 'Configure Settings', 'disabled-source-disabled-right-click-and-content-protection' );
                    $btn_class = 'jh-btn-configure';
                    $status_label = __( 'Active', 'disabled-source-disabled-right-click-and-content-protection' );
                    $status_class = 'jh-status-active';
                }
                ?>
                <div class="jh-plugin-card <?php echo esc_attr( $status_class ); ?>">
                    <div class="jh-plugin-card-header">
                        <div class="jh-plugin-icon-box" style="background: <?php echo esc_attr( $data['gradient'] ); ?>">
                            <?php echo $data['icon_svg']; //phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        </div>
                        <div class="jh-plugin-title-box">
                            <span class="jh-plugin-cat"><?php echo esc_html( $data['category'] ); ?></span>
                            <h3><?php echo esc_html( $data['name'] ); ?></h3>
                        </div>
                    </div>

                    <div class="jh-plugin-card-body">
                        <p class="jh-plugin-desc"><?php echo esc_html( $data['description'] ); ?></p>
                        
                        <div class="jh-plugin-features">
                            <ul>
                                <?php foreach ( $data['features'] as $feature ) : ?>
                                    <li>
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="feature-check"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span><?php echo esc_html( $feature ); ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>

                    <div class="jh-plugin-card-footer">
                        <a href="<?php echo esc_url( $action_url ); ?>" class="jh-btn <?php echo esc_attr( $btn_class ); ?>">
                            <?php echo esc_html( $btn_text ); ?>
                        </a>
                        <a href="<?php echo esc_url( $data['wporg_url'] ); ?>" target="_blank" class="jh-btn jh-btn-link">
                            <?php esc_html_e('Learn More', 'disabled-source-disabled-right-click-and-content-protection' ); ?>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="external-link-icon"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
                        </a>
                        <span class="jh-plugin-status-badge <?php echo esc_attr( $status_class ); ?>">
                            <?php echo esc_html( $status_label ); ?>
                        </span>
                    </div>
                </div>
                <?php
            }
            ?>
        </div>

        <div class="jh-more-plugins-footer-box">
            <div class="jh-footer-gradient-bar"></div>
            <div class="jh-footer-box-content">
                <div class="jh-footer-logo">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                </div>
                <div class="jh-footer-text">
                    <h3><?php esc_html_e('Need Custom WordPress Solutions?', 'disabled-source-disabled-right-click-and-content-protection' ); ?></h3>
                    <p><?php esc_html_e('We build premium themes, custom plugins, and complete WooCommerce stores tailored to your brand goals.', 'disabled-source-disabled-right-click-and-content-protection' ); ?></p>
                </div>
                <div class="jh-footer-actions">
                    <a href="https://profiles.wordpress.org/jahidcse/" target="_blank" class="jh-btn jh-btn-footer-primary">
                        <?php esc_html_e('Visit Developer Profile', 'disabled-source-disabled-right-click-and-content-protection' ); ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php
}
