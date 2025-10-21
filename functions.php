<?php
/**
 * Bootstrap FAQ Theme Functions
 * 
 * Main functions file for the theme. Handles enqueuing scripts, styles,
 * theme setup, and ACF configuration.
 */

// Prevent direct access to this file
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme Setup
 * Registers support for various WordPress features
 */
function bootstrap_faq_theme_setup() {
    // Add support for title tag
    add_theme_support('title-tag');
    
    // Add support for post thumbnails
    add_theme_support('post-thumbnails');
    
    // Add support for HTML5 markup
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    
    // Register navigation menu
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'bootstrap-faq-theme'),
    ));
}
add_action('after_setup_theme', 'bootstrap_faq_theme_setup');

/**
 * Enqueue Stylesheets
 * Loads Bootstrap CSS and theme styles
 */
function bootstrap_faq_enqueue_styles() {
    // Bootstrap CSS - loaded from local file
    wp_enqueue_style(
        'bootstrap-css',
        get_template_directory_uri() . '/assets/css/bootstrap.min.css',
        array(),
        '5.3.0'
    );
    
    // Main theme stylesheet
    wp_enqueue_style(
        'theme-style',
        get_stylesheet_uri(),
        array('bootstrap-css'),
        wp_get_theme()->get('Version')
    );
    
    // RTL support - load RTL stylesheet if needed
    if (is_rtl()) {
        wp_enqueue_style(
            'bootstrap-rtl',
            get_template_directory_uri() . '/assets/css/bootstrap.rtl.min.css',
            array('bootstrap-css'),
            '5.3.0'
        );
    }
}
add_action('wp_enqueue_scripts', 'bootstrap_faq_enqueue_styles');

/**
 * Enqueue JavaScript Files
 * Loads Bootstrap JS bundle and custom scripts
 */
function bootstrap_faq_enqueue_scripts() {
    // WordPress includes jQuery by default, so we just enqueue it
    wp_enqueue_script('jquery');
    
    // Bootstrap Bundle (includes Popper.js for dropdowns, tooltips, etc.)
    wp_enqueue_script(
        'bootstrap-bundle',
        get_template_directory_uri() . '/assets/js/bootstrap.bundle.min.js',
        array('jquery'),
        '5.3.0',
        true // Load in footer
    );
    
    // Custom JS for accordion behavior
    wp_enqueue_script(
        'custom-faq-script',
        get_template_directory_uri() . '/assets/js/custom.js',
        array('jquery', 'bootstrap-bundle'),
        wp_get_theme()->get('Version'),
        true // Load in footer
    );
}
add_action('wp_enqueue_scripts', 'bootstrap_faq_enqueue_scripts');

/**
 * ACF JSON Save Point
 * Tells ACF to save field groups to our theme's acf-json folder
 */
function bootstrap_faq_acf_json_save_point($path) {
    // Update path to theme's acf-json folder
    $path = get_stylesheet_directory() . '/acf-json';
    return $path;
}
add_filter('acf/settings/save_json', 'bootstrap_faq_acf_json_save_point');

/**
 * ACF JSON Load Point
 * Tells ACF to load field groups from our theme's acf-json folder
 */
function bootstrap_faq_acf_json_load_point($paths) {
    // Remove original path
    unset($paths[0]);
    
    // Add theme's acf-json folder path
    $paths[] = get_stylesheet_directory() . '/acf-json';
    
    return $paths;
}
add_filter('acf/settings/load_json', 'bootstrap_faq_acf_json_load_point');

/**
 * Create ACF Field Group for FAQ (This is not needed, since we are creating acf fields from the admin UI, which the plugin is made for.)
 * Programmatically creates the FAQ repeater field if it doesn't exist
 */
// function bootstrap_faq_create_acf_fields() {
//     // Check if ACF function exists
//     if (function_exists('acf_add_local_field_group')) {
        
//         acf_add_local_field_group(array(
//             'key' => 'group_faq_repeater',
//             'title' => 'FAQ Section',
//             'fields' => array(
//                 array(
//                     'key' => 'field_faq_items',
//                     'label' => 'שאלות ותשובות',
//                     'name' => 'faq_items',
//                     'type' => 'repeater',
//                     'instructions' => 'הוסף כאן את שאלות ותשובות השאלות הנפוצות שלך. כל שורה מייצגת פריט שאלות נפוצות אחד.',
//                     'required' => 0,
//                     'layout' => 'block',
//                     'button_label' => 'Add FAQ Item',
//                     'min' => 0,
//                     'max' => 0,
//                     'sub_fields' => array(
//                         array(
//                             'key' => 'field_faq_question',
//                             'label' => 'שאלה',
//                             'name' => 'question',
//                             'type' => 'text',
//                             'instructions' => 'הזן את שאלת השאלות הנפוצות.',
//                             'required' => 1,
//                             'placeholder' => 'מהי שאלתך?',
//                         ),
//                         array(
//                             'key' => 'field_faq_answer',
//                             'label' => 'תשובה',
//                             'name' => 'answer',
//                             'type' => 'wysiwyg',
//                             'instructions' => 'הזן את התשובה לשאלה זו.',
//                             'required' => 1,
//                             'tabs' => 'all',
//                             'toolbar' => 'full',
//                             'media_upload' => 1,
//                         ),
//                     ),
//                 ),
//             ),
//             'location' => array(
//                 array(
//                     array(
//                         'param' => 'page_template',
//                         'operator' => '==',
//                         'value' => 'template-faq.php',
//                     ),
//                 ),
//             ),
//             'menu_order' => 0,
//             'position' => 'normal',
//             'style' => 'default',
//             'label_placement' => 'top',
//             'instruction_placement' => 'label',
//         ));
//     }
// }
//add_action('acf/init', 'bootstrap_faq_create_acf_fields');

/**
 * Add admin notice if ACF Pro is not installed
 */
function bootstrap_faq_acf_admin_notice() {
    if (!class_exists('ACF')) {
        ?>
        <div class="notice notice-error">
            <p>
                <strong>Bootstrap FAQ Theme:</strong> 
                <?php _e('This theme requires ACF Pro plugin to be installed and activated for the FAQ template to work properly.', 'bootstrap-faq-theme'); ?>
            </p>
        </div>
        <?php
    }
}
add_action('admin_notices', 'bootstrap_faq_acf_admin_notice');