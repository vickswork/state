<?php
/**
 * Template Name: Landing Page
 * Description: Custom landing page template for replicating site designs
 */

// Disable default WordPress header and footer
// Remove this if you want to keep your theme's header/footer
get_header(); // Comment this out for standalone landing page
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <?php wp_head(); ?>
    
    <!-- Enqueue landing page specific styles -->
    <link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/assets/css/landing-page.css">
    
    <!-- Google Fonts - Replace with your preferred fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;900&display=swap" rel="stylesheet">
</head>

<body <?php body_class('landing-page'); ?>>

<!-- Navigation (Optional - remove if not needed) -->
<nav class="landing-nav">
    <div class="container">
        <div class="nav-wrapper">
            <div class="logo">
                <?php if (has_custom_logo()) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <h2><?php bloginfo('name'); ?></h2>
                <?php endif; ?>
            </div>
            <div class="nav-cta">
                <a href="#contact" class="btn btn-primary">Get Started</a>
            </div>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero-section" id="hero">
    <div class="container">
        <div class="hero-content">
            <div class="hero-text">
                <h1 class="hero-title">
                    <?php 
                    // Get custom field or use default
                    $hero_title = get_post_meta(get_the_ID(), 'hero_title', true);
                    echo $hero_title ? esc_html($hero_title) : 'Transform Your Business With Our Solution';
                    ?>
                </h1>
                <p class="hero-subtitle">
                    <?php 
                    $hero_subtitle = get_post_meta(get_the_ID(), 'hero_subtitle', true);
                    echo $hero_subtitle ? esc_html($hero_subtitle) : 'The complete solution to grow your business online. Get started in minutes, no credit card required.';
                    ?>
                </p>
                <div class="hero-cta">
                    <a href="#contact" class="btn btn-primary btn-large">Start Free Trial</a>
                    <a href="#features" class="btn btn-outline btn-large">Learn More</a>
                </div>
                <div class="hero-stats">
                    <div class="stat-item">
                        <span class="stat-number">10K+</span>
                        <span class="stat-label">Happy Customers</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">99.9%</span>
                        <span class="stat-label">Uptime</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">24/7</span>
                        <span class="stat-label">Support</span>
                    </div>
                </div>
            </div>
            <div class="hero-image">
                <?php 
                $hero_image = get_post_meta(get_the_ID(), 'hero_image', true);
                if ($hero_image) : ?>
                    <img src="<?php echo esc_url($hero_image); ?>" alt="Hero Image">
                <?php else : ?>
                    <div class="hero-placeholder">
                        <!-- Placeholder for hero image -->
                        <svg viewBox="0 0 500 400" xmlns="http://www.w3.org/2000/svg">
                            <rect width="500" height="400" fill="#e0e7ff"/>
                            <text x="50%" y="50%" text-anchor="middle" fill="#4f46e5" font-size="20" font-family="Arial">Your Hero Image</text>
                        </svg>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features-section" id="features">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Powerful Features</h2>
            <p class="section-subtitle">Everything you need to succeed</p>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/>
                    </svg>
                </div>
                <h3 class="feature-title">Lightning Fast</h3>
                <p class="feature-description">Optimized for speed and performance. Your pages load in milliseconds.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                </div>
                <h3 class="feature-title">Secure & Safe</h3>
                <p class="feature-description">Bank-level encryption and security. Your data is always protected.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="2" y="7" width="20" height="14" rx="2" ry="2"/>
                        <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>
                    </svg>
                </div>
                <h3 class="feature-title">Mobile Ready</h3>
                <p class="feature-description">Perfect on any device. Responsive design that works everywhere.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12 6 12 12 16 14"/>
                    </svg>
                </div>
                <h3 class="feature-title">24/7 Support</h3>
                <p class="feature-description">Round-the-clock customer support. We're always here to help.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="12" y1="1" x2="12" y2="23"/>
                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                    </svg>
                </div>
                <h3 class="feature-title">Affordable</h3>
                <p class="feature-description">Transparent pricing with no hidden fees. Cancel anytime.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                        <polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                </div>
                <h3 class="feature-title">Easy Setup</h3>
                <p class="feature-description">Get started in minutes. No technical knowledge required.</p>
            </div>
        </div>
    </div>
</section>

<!-- Benefits Section -->
<section class="benefits-section" id="benefits">
    <div class="container">
        <div class="benefit-row">
            <div class="benefit-content">
                <h2>Boost Your Productivity</h2>
                <p>Streamline your workflow with powerful automation tools. Save hours every week and focus on what matters most.</p>
                <ul class="benefit-list">
                    <li>Automated workflows</li>
                    <li>Smart integrations</li>
                    <li>Real-time collaboration</li>
                    <li>Advanced analytics</li>
                </ul>
                <a href="#contact" class="btn btn-primary">Get Started</a>
            </div>
            <div class="benefit-image">
                <div class="image-placeholder">
                    <svg viewBox="0 0 400 300" xmlns="http://www.w3.org/2000/svg">
                        <rect width="400" height="300" fill="#f3f4f6"/>
                        <text x="50%" y="50%" text-anchor="middle" fill="#9ca3af" font-size="16">Benefit Image 1</text>
                    </svg>
                </div>
            </div>
        </div>
        
        <div class="benefit-row reverse">
            <div class="benefit-content">
                <h2>Scale Without Limits</h2>
                <p>Grow your business without worrying about infrastructure. Our platform scales automatically with your needs.</p>
                <ul class="benefit-list">
                    <li>Unlimited users</li>
                    <li>Auto-scaling infrastructure</li>
                    <li>99.9% uptime guarantee</li>
                    <li>Global CDN</li>
                </ul>
                <a href="#contact" class="btn btn-primary">Learn More</a>
            </div>
            <div class="benefit-image">
                <div class="image-placeholder">
                    <svg viewBox="0 0 400 300" xmlns="http://www.w3.org/2000/svg">
                        <rect width="400" height="300" fill="#f3f4f6"/>
                        <text x="50%" y="50%" text-anchor="middle" fill="#9ca3af" font-size="16">Benefit Image 2</text>
                    </svg>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="testimonials-section" id="testimonials">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">What Our Customers Say</h2>
            <p class="section-subtitle">Join thousands of satisfied customers</p>
        </div>
        <div class="testimonials-grid">
            <div class="testimonial-card">
                <div class="testimonial-rating">★★★★★</div>
                <p class="testimonial-text">"This product has completely transformed how we work. Highly recommended!"</p>
                <div class="testimonial-author">
                    <div class="author-avatar">JD</div>
                    <div class="author-info">
                        <div class="author-name">John Doe</div>
                        <div class="author-position">CEO, TechCorp</div>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-rating">★★★★★</div>
                <p class="testimonial-text">"Amazing support and incredible features. Worth every penny!"</p>
                <div class="testimonial-author">
                    <div class="author-avatar">JS</div>
                    <div class="author-info">
                        <div class="author-name">Jane Smith</div>
                        <div class="author-position">Marketing Director</div>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-rating">★★★★★</div>
                <p class="testimonial-text">"The best investment we've made for our business this year."</p>
                <div class="testimonial-author">
                    <div class="author-avatar">MJ</div>
                    <div class="author-info">
                        <div class="author-name">Mike Johnson</div>
                        <div class="author-position">Founder, StartupXYZ</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section" id="contact">
    <div class="container">
        <div class="cta-content">
            <h2 class="cta-title">Ready to Get Started?</h2>
            <p class="cta-subtitle">Join thousands of businesses already using our platform</p>
            <div class="cta-form">
                <!-- Replace with your form shortcode -->
                <?php 
                $form_shortcode = get_post_meta(get_the_ID(), 'contact_form_shortcode', true);
                if ($form_shortcode) {
                    echo do_shortcode($form_shortcode);
                } else {
                    // Default form HTML
                ?>
                <form class="contact-form" method="post" action="">
                    <input type="email" name="email" placeholder="Enter your email" required>
                    <button type="submit" class="btn btn-primary">Start Free Trial</button>
                </form>
                <p class="form-note">No credit card required. Cancel anytime.</p>
                <?php } ?>
            </div>
            <div class="trust-badges">
                <div class="badge">✓ Free 14-day trial</div>
                <div class="badge">✓ No credit card required</div>
                <div class="badge">✓ Cancel anytime</div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="landing-footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-column">
                <h4>Company</h4>
                <ul>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Careers</a></li>
                    <li><a href="#">Press</a></li>
                    <li><a href="#">Blog</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>Product</h4>
                <ul>
                    <li><a href="#">Features</a></li>
                    <li><a href="#">Pricing</a></li>
                    <li><a href="#">Security</a></li>
                    <li><a href="#">Updates</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>Resources</h4>
                <ul>
                    <li><a href="#">Documentation</a></li>
                    <li><a href="#">API</a></li>
                    <li><a href="#">Support</a></li>
                    <li><a href="#">Community</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>Legal</h4>
                <ul>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms of Service</a></li>
                    <li><a href="#">Cookie Policy</a></li>
                    <li><a href="#">GDPR</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.</p>
            <div class="social-links">
                <a href="#" aria-label="Facebook">FB</a>
                <a href="#" aria-label="Twitter">TW</a>
                <a href="#" aria-label="LinkedIn">LI</a>
                <a href="#" aria-label="Instagram">IG</a>
            </div>
        </div>
    </div>
</footer>

<!-- Enqueue landing page specific scripts -->
<script src="<?php echo get_stylesheet_directory_uri(); ?>/assets/js/landing-page.js"></script>

<?php wp_footer(); ?>
</body>
</html>
