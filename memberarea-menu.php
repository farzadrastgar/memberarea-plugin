<?php
/*
Plugin Name: Member Area Menu
Description: Adds a right-side WooCommerce member area menu with user info and Font Awesome icons.
Version: 1.0
Author: Your Name
*/

if (!defined('ABSPATH')) exit; // Exit if accessed directly

class MemberAreaMenu {

    public function __construct() {
        add_action('init', [$this, 'register_memberarea_menu']);
        add_action('wp_body_open', [$this, 'render_memberarea']);
        add_action('wp_enqueue_scripts', [$this, 'enqueue_assets']);
        add_action('wp_header', [$this, 'render_memberarea']);
    }

    public function register_memberarea_menu() {
        register_nav_menu('memberarea', __('Member Area Menu'));
    }

    public function enqueue_assets() {
        wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css', [], '6.5.0');
        wp_enqueue_style('memberarea-style', plugin_dir_url(__FILE__) . 'css/memberarea.css');
        wp_enqueue_script('memberarea-js', plugin_dir_url(__FILE__) . 'js/memberarea.js', [], false, true);
    }

    public function render_memberarea() {
        if (!is_user_logged_in()) return;
        $current_user = wp_get_current_user();
        ?>
<header class="memberarea-header">
    <div class="container">
        <div class="logo"><?php the_custom_logo(); ?></div>

        <!-- SAMPLE STATIC MENU | COMMENT THIS PART IF YOU WISH TO ACTIVATE DYNAMIC MENU -->

        <nav class="static-menu">
            <ul>
                <li><a href="#"><i class="fa-solid fa-graduation-cap"></i></i> LEARNPLATFORM</a></li>
                <li><a href="#"><i class="fa-solid fa-chart-line"></i> ALGOS</a></li>
                <li><a href="#"><i class="fa-regular fa-file-lines"></i> PORTFOLIO</a></li>
                <li><a href="#"><i class="fa-solid fa-chart-column"></i> CHARTS</a></li>
                <li><a href="#"><i class="fa-solid fa-user-group"></i> BONUSPROGROM</a></li>
            </ul>
        </nav>

        <!-- IN CASE OF NEED FOR A DYNAMIC MENU UNCOMMENT THIS BLOCK AND ASSIGN A MENU INSIDE WORDPRESS TO  Member Area Menu -->


        <!-- <nav class="main-menu">
            <?php
            //     if (has_nav_menu('memberarea')) {
            //     wp_nav_menu([
            //         'theme_location' => 'memberarea',
            //         'menu_class'     => 'menu',
            //         'container'      => false,
            //         'fallback_cb'    => false,
            //     ]);
            // } else {
            //     echo '<p>Please assign a menu to the Member Area Menu location.</p>';
            // }
            ?>
        </nav> -->


        <div class="user-area">
            <div class="user-toggle" onclick="toggleMenu()">
                <?php echo get_avatar($current_user->ID, 35,'', 'User Avatar', ['class' => 'user-avatar']);?>

                <span>Hallo <?php echo($current_user->first_name)?></span>
                <i class="fa fa-chevron-down"></i>
            </div>
            <div id="user-dropdown" class="dropdown">
                <a href="<?php echo wc_get_account_endpoint_url('dashboard'); ?>"><i class="fa fa-user"></i> Profil</a>
                <a href="<?php echo wc_get_account_endpoint_url('orders'); ?>"><i class="fa fa-box"></i>
                    Bestellungen</a>
                <a href="<?php echo wc_get_account_endpoint_url('subscriptions'); ?>"><i class="fa fa-sync"></i>
                    Abonnements</a>
                <a href="<?php echo wc_get_account_endpoint_url('edit-address'); ?>"><i
                        class="fa fa-map-marker-alt"></i> Adressen bearbeiten</a>
                <a href="<?php echo wc_get_account_endpoint_url('edit-account'); ?>"><i class="fa fa-lock"></i> Passwort
                    ändern</a>
                <a href="#"><i class="fa fa-lightbulb"></i> Verbesserungsvorschläge</a>
                <a href="<?php echo wp_logout_url(home_url()); ?>"><i class="fa fa-sign-out-alt"></i> Abmelden</a>
            </div>
        </div>

    </div>
</header>
<?php
    }
}

new MemberAreaMenu();