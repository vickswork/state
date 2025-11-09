<?php
/**
 * Landing Page Theme Functions
 * Enqueue styles and scripts for the landing page template
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Enqueue landing page styles and scripts
 */
function landing_page_enqueue_assets() {
    // Only load on pages using the landing page template
    if (is_page_template('landing-page.php')) {
        
        // Enqueue landing page CSS
        wp_enqueue_style(
            'landing-page-style',
            get_stylesheet_directory_uri() . '/assets/css/landing-page.css',
            array(),
            '1.0.0'
        );
        
        // Enqueue landing page JavaScript
        wp_enqueue_script(
            'landing-page-script',
            get_stylesheet_directory_uri() . '/assets/js/landing-page.js',
            array(),
            '1.0.0',
            true // Load in footer
        );
    }
}
add_action('wp_enqueue_scripts', 'landing_page_enqueue_assets');

/**
 * Register custom meta fields for landing page
 */
function landing_page_register_meta_fields() {
    // Hero title
    register_post_meta('page', 'hero_title', array(
        'type'         => 'string',
        'single'       => true,
        'show_in_rest' => true,
        'default'      => 'Transform Your Business With Our Solution',
    ));
    
    // Hero subtitle
    register_post_meta('page', 'hero_subtitle', array(
        'type'         => 'string',
        'single'       => true,
        'show_in_rest' => true,
        'default'      => 'The complete solution to grow your business online.',
    ));
    
    // Hero image
    register_post_meta('page', 'hero_image', array(
        'type'         => 'string',
        'single'       => true,
        'show_in_rest' => true,
    ));
    
    // Contact form shortcode
    register_post_meta('page', 'contact_form_shortcode', array(
        'type'         => 'string',
        'single'       => true,
        'show_in_rest' => true,
    ));
}
add_action('init', 'landing_page_register_meta_fields');

/**
 * Add custom meta boxes for landing page settings
 */
function landing_page_add_meta_boxes() {
    add_meta_box(
        'landing_page_settings',
        'Landing Page Settings',
        'landing_page_meta_box_callback',
        'page',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'landing_page_add_meta_boxes');

/**
 * Meta box callback function
 */
function landing_page_meta_box_callback($post) {
    // Add nonce for security
    wp_nonce_field('landing_page_meta_box', 'landing_page_meta_box_nonce');
    
    // Get current values
    $hero_title = get_post_meta($post->ID, 'hero_title', true);
    $hero_subtitle = get_post_meta($post->ID, 'hero_subtitle', true);
    $hero_image = get_post_meta($post->ID, 'hero_image', true);
    $contact_form_shortcode = get_post_meta($post->ID, 'contact_form_shortcode', true);
    ?>
    
    <div style="padding: 15px 0;">
        <p>
            <label for="hero_title" style="display: block; margin-bottom: 5px; font-weight: 600;">
                Hero Title:
            </label>
            <input 
                type="text" 
                id="hero_title" 
                name="hero_title" 
                value="<?php echo esc_attr($hero_title); ?>" 
                style="width: 100%; padding: 8px;"
                placeholder="Transform Your Business With Our Solution"
            >
        </p>
        
        <p>
            <label for="hero_subtitle" style="display: block; margin-bottom: 5px; font-weight: 600;">
                Hero Subtitle:
            </label>
            <textarea 
                id="hero_subtitle" 
                name="hero_subtitle" 
                rows="3" 
                style="width: 100%; padding: 8px;"
                placeholder="The complete solution to grow your business online."
            ><?php echo esc_textarea($hero_subtitle); ?></textarea>
        </p>
        
        <p>
            <label for="hero_image" style="display: block; margin-bottom: 5px; font-weight: 600;">
                Hero Image URL:
            </label>
            <input 
                type="url" 
                id="hero_image" 
                name="hero_image" 
                value="<?php echo esc_url($hero_image); ?>" 
                style="width: 100%; padding: 8px;"
                placeholder="https://example.com/image.jpg"
            >
            <button type="button" class="button" id="upload_hero_image">Upload Image</button>
        </p>
        
        <p>
            <label for="contact_form_shortcode" style="display: block; margin-bottom: 5px; font-weight: 600;">
                Contact Form Shortcode:
            </label>
            <input 
                type="text" 
                id="contact_form_shortcode" 
                name="contact_form_shortcode" 
                value="<?php echo esc_attr($contact_form_shortcode); ?>" 
                style="width: 100%; padding: 8px;"
                placeholder="[contact-form-7 id='123']"
            >
            <small style="color: #666;">Enter your Contact Form 7 or WPForms shortcode here.</small>
        </p>
    </div>
    
    <script>
    jQuery(document).ready(function($) {
        $('#upload_hero_image').click(function(e) {
            e.preventDefault();
            var image = wp.media({ 
                title: 'Upload Hero Image',
                multiple: false
            }).open()
            .on('select', function(e){
                var uploaded_image = image.state().get('selection').first();
                var image_url = uploaded_image.toJSON().url;
                $('#hero_image').val(image_url);
            });
        });
    });
    </script>
    
    <?php
}

/**
 * Save meta box data
 */
function landing_page_save_meta_box_data($post_id) {
    // Check if nonce is set
    if (!isset($_POST['landing_page_meta_box_nonce'])) {
        return;
    }
    
    // Verify nonce
    if (!wp_verify_nonce($_POST['landing_page_meta_box_nonce'], 'landing_page_meta_box')) {
        return;
    }
    
    // Check if autosave
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    // Check user permissions
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    
    // Save fields
    $fields = array('hero_title', 'hero_subtitle', 'hero_image', 'contact_form_shortcode');
    
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, $field, sanitize_text_field($_POST[$field]));
        }
    }
}
add_action('save_post', 'landing_page_save_meta_box_data');

/**
 * Add theme support
 */
function landing_page_theme_support() {
    // Add support for custom logo
    add_theme_support('custom-logo', array(
        'height'      => 50,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    
    // Add support for title tag
    add_theme_support('title-tag');
    
    // Add support for post thumbnails
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'landing_page_theme_support');

/**
 * Remove admin bar on landing pages for cleaner look
 * Uncomment if you want to hide admin bar on landing pages
 */
/*
function landing_page_remove_admin_bar() {
    if (is_page_template('landing-page.php')) {
        show_admin_bar(false);
    }
}
add_action('wp_head', 'landing_page_remove_admin_bar');
*/

/**
 * Add custom body class for landing pages
 */
function landing_page_body_class($classes) {
    if (is_page_template('landing-page.php')) {
        $classes[] = 'landing-page';
    }
    return $classes;
}
add_filter('body_class', 'landing_page_body_class');

/**
 * Disable comments on landing pages
 */
function landing_page_disable_comments($open, $post_id) {
    $post = get_post($post_id);
    if ($post && get_page_template_slug($post_id) === 'landing-page.php') {
        return false;
    }
    return $open;
}
add_filter('comments_open', 'landing_page_disable_comments', 10, 2);

/**
 * Optimize landing page for SEO
 */
function landing_page_seo_meta_tags() {
    if (is_page_template('landing-page.php')) {
        ?>
        <meta name="robots" content="index, follow">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
        <?php
    }
}
add_action('wp_head', 'landing_page_seo_meta_tags', 1);
