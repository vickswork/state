<?php
/**
 * Template Name: Landing Page
 * 
 * This is a custom WordPress page template for landing pages.
 * To use this template:
 * 1. Upload this file to your active theme's directory (wp-content/themes/your-theme/)
 * 2. Create a new page in WordPress admin
 * 3. Select "Landing Page" as the page template
 * 4. Add your content
 */

get_header(); ?>

<div id="landing-page" class="landing-page-container">
    
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title"><?php echo esc_html(get_field('hero_title') ?: get_the_title()); ?></h1>
                <p class="hero-subtitle"><?php echo esc_html(get_field('hero_subtitle') ?: 'Your compelling subtitle goes here'); ?></p>
                <?php if (get_field('hero_button_text')): ?>
                    <a href="<?php echo esc_url(get_field('hero_button_link') ?: '#'); ?>" class="btn btn-primary">
                        <?php echo esc_html(get_field('hero_button_text')); ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <h2 class="section-title">Features</h2>
            <div class="features-grid">
                <?php
                // Using Advanced Custom Fields (ACF) - if not available, use default content
                if (function_exists('have_rows') && have_rows('features')):
                    while (have_rows('features')): the_row();
                        $icon = get_sub_field('icon');
                        $title = get_sub_field('title');
                        $description = get_sub_field('description');
                ?>
                    <div class="feature-item">
                        <?php if ($icon): ?>
                            <div class="feature-icon"><?php echo $icon; ?></div>
                        <?php endif; ?>
                        <h3><?php echo esc_html($title); ?></h3>
                        <p><?php echo esc_html($description); ?></p>
                    </div>
                <?php
                    endwhile;
                else:
                    // Default features if ACF is not available
                    $default_features = [
                        ['title' => 'Feature One', 'description' => 'Description of feature one'],
                        ['title' => 'Feature Two', 'description' => 'Description of feature two'],
                        ['title' => 'Feature Three', 'description' => 'Description of feature three'],
                    ];
                    foreach ($default_features as $feature):
                ?>
                    <div class="feature-item">
                        <h3><?php echo esc_html($feature['title']); ?></h3>
                        <p><?php echo esc_html($feature['description']); ?></p>
                    </div>
                <?php
                    endforeach;
                endif;
                ?>
            </div>
        </div>
    </section>

    <!-- Content Section -->
    <section class="content-section">
        <div class="container">
            <div class="content-wrapper">
                <?php
                while (have_posts()):
                    the_post();
                    the_content();
                endwhile;
                ?>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <h2 class="cta-title"><?php echo esc_html(get_field('cta_title') ?: 'Ready to Get Started?'); ?></h2>
            <p class="cta-text"><?php echo esc_html(get_field('cta_text') ?: 'Join thousands of satisfied customers today.'); ?></p>
            <?php if (get_field('cta_button_text')): ?>
                <a href="<?php echo esc_url(get_field('cta_button_link') ?: '#'); ?>" class="btn btn-primary btn-large">
                    <?php echo esc_html(get_field('cta_button_text')); ?>
                </a>
            <?php endif; ?>
        </div>
    </section>

</div>

<?php get_footer(); ?>
