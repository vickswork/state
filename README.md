# WordPress Landing Page Replication Guide

This guide will help you replicate a site page as a WordPress landing page.

## Files Included

1. **page-landing.php** - WordPress page template
2. **style-landing.css** - Landing page styles
3. **functions-enqueue.php** - Code to add to functions.php

## Quick Start

### Option 1: Using the Template Files

1. **Upload the template file:**
   - Copy `page-landing.php` to your active theme's directory:
     ```
     wp-content/themes/your-theme/page-landing.php
     ```

2. **Add the CSS:**
   - Option A: Copy the contents of `style-landing.css` to your theme's `style.css`
   - Option B: Add the code from `functions-enqueue.php` to your theme's `functions.php` and upload `style-landing.css` to your theme directory

3. **Create a new page:**
   - Go to WordPress Admin → Pages → Add New
   - Give it a title
   - In the Page Attributes box, select "Landing Page" as the template
   - Publish the page

### Option 2: Replicating an Existing Website Page

If you have an existing HTML page you want to replicate:

1. **Get the HTML source:**
   - Open the page you want to replicate in a browser
   - Right-click → View Page Source
   - Copy the HTML

2. **Extract the structure:**
   - Identify the main sections (header, hero, features, content, footer)
   - Extract the CSS styles

3. **Convert to WordPress:**
   - Replace static content with WordPress functions:
     - `<?php the_title(); ?>` for page title
     - `<?php the_content(); ?>` for page content
     - `<?php get_header(); ?>` and `<?php get_footer(); ?>` for theme integration

4. **Create custom fields (optional):**
   - Install Advanced Custom Fields (ACF) plugin for flexible content
   - Or use WordPress Customizer for simpler options

## Converting HTML to WordPress Template

### Step-by-Step Process:

1. **Create a new PHP file** in your theme directory (e.g., `page-landing.php`)

2. **Add the template header:**
   ```php
   <?php
   /**
    * Template Name: Landing Page
    */
   get_header();
   ?>
   ```

3. **Convert HTML elements:**
   - Replace hardcoded text with WordPress functions
   - Use `esc_html()` and `esc_url()` for security
   - Replace images with `wp_get_attachment_image()` or `get_field()`

4. **Add dynamic content:**
   ```php
   <?php while (have_posts()): the_post(); ?>
       <h1><?php the_title(); ?></h1>
       <?php the_content(); ?>
   <?php endwhile; ?>
   ```

5. **Close the template:**
   ```php
   <?php get_footer(); ?>
   ```

## Using Advanced Custom Fields (ACF)

For more flexibility, install the ACF plugin and create fields:

1. Install ACF plugin
2. Create field groups:
   - Hero Section (title, subtitle, button text, button link)
   - Features (repeater field with icon, title, description)
   - CTA Section (title, text, button)

3. Use `get_field()` in your template to display the fields

## Customization Tips

- **Colors:** Modify the CSS gradient values in `style-landing.css`
- **Layout:** Adjust grid columns in `.features-grid`
- **Typography:** Update font sizes and families in CSS
- **Images:** Use WordPress media library or ACF image fields

## Testing

1. Create a test page using the template
2. Preview the page
3. Check responsiveness on mobile devices
4. Test all buttons and links

## Need Help Replicating a Specific Site?

If you have a specific URL or HTML file you want to replicate:
1. Share the URL or upload the HTML file
2. I can help convert it to WordPress format
3. Extract and adapt the styles

## Common WordPress Functions

- `get_header()` - Include theme header
- `get_footer()` - Include theme footer
- `the_title()` - Display page title
- `the_content()` - Display page content
- `get_field('field_name')` - Get ACF field value
- `esc_html()` - Escape HTML output
- `esc_url()` - Escape URL output
- `wp_get_attachment_image()` - Display image from media library

## Troubleshooting

- **Template not showing:** Make sure the file is in the correct theme directory
- **Styles not loading:** Check that CSS is enqueued in functions.php
- **Content not displaying:** Verify WordPress loop is correct
- **Images broken:** Check image paths and WordPress media library
