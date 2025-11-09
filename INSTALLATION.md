# WordPress Landing Page - Installation Guide

## Quick Installation Steps

### Step 1: Upload Files to Your WordPress Theme

1. **Access your WordPress site via FTP or File Manager**
   - Connect to your server using an FTP client (FileZilla, Cyberduck) or use your hosting control panel's file manager

2. **Navigate to your theme directory**
   ```
   /wp-content/themes/your-active-theme/
   ```

3. **Upload the following files:**

   #### Main Template File
   - Upload `landing-page.php` to the theme root directory
   ```
   /wp-content/themes/your-theme/landing-page.php
   ```

   #### Asset Files
   - Create folders if they don't exist:
   ```
   /wp-content/themes/your-theme/assets/css/
   /wp-content/themes/your-theme/assets/js/
   ```
   
   - Upload:
     - `landing-page.css` to `/assets/css/`
     - `landing-page.js` to `/assets/js/`

   #### Functions File
   - **IMPORTANT**: Don't overwrite your existing `functions.php`!
   - Open your theme's existing `functions.php` file
   - Copy the content from the provided `functions.php` file
   - Paste it at the END of your existing `functions.php`

### Step 2: Create a New Landing Page

1. **Log into WordPress Admin**
   - Go to `yoursite.com/wp-admin`

2. **Create a New Page**
   - Navigate to Pages → Add New
   - Give your page a title (e.g., "Welcome" or "Home")

3. **Select the Landing Page Template**
   - In the right sidebar, look for "Page Attributes"
   - Under "Template", select "Landing Page"
   - Click "Publish"

4. **Customize Your Landing Page**
   - Scroll down to find "Landing Page Settings" meta box
   - Fill in:
     - Hero Title
     - Hero Subtitle
     - Hero Image URL (or upload an image)
     - Contact Form Shortcode (if using Contact Form 7 or WPForms)

### Step 3: Customize Colors and Branding

1. **Edit the CSS file** (`assets/css/landing-page.css`)
   
2. **Find the CSS variables section** (near the top):
   ```css
   :root {
     --primary-color: #4f46e5;      /* Change to your brand color */
     --secondary-color: #10b981;     /* Change to your secondary color */
     --accent-color: #f59e0b;        /* Change to your accent color */
   }
   ```

3. **Update the colors** to match your brand

4. **Save the file** and clear your cache

### Step 4: Add Your Content

#### Option 1: Edit the Template File Directly
1. Open `landing-page.php` in a text editor
2. Find the sections you want to customize:
   - Hero Section
   - Features Section
   - Benefits Section
   - Testimonials Section
   - CTA Section
3. Replace placeholder text with your content
4. Save and upload

#### Option 2: Use WordPress Custom Fields
1. In the page editor, use the "Landing Page Settings" meta box
2. Fill in your custom content
3. The template will automatically use these values

### Step 5: Set Up Contact Forms (Optional)

#### Using Contact Form 7:
1. Install Contact Form 7 plugin
2. Create a new form
3. Copy the shortcode (e.g., `[contact-form-7 id="123" title="Contact form"]`)
4. Paste it in the "Contact Form Shortcode" field in Landing Page Settings

#### Using WPForms:
1. Install WPForms plugin
2. Create a new form
3. Copy the shortcode (e.g., `[wpforms id="123"]`)
4. Paste it in the "Contact Form Shortcode" field

### Step 6: Testing

1. **View your landing page** in a browser
2. **Test on multiple devices**:
   - Desktop
   - Tablet
   - Mobile phone

3. **Check functionality**:
   - Smooth scrolling links work
   - Forms submit correctly
   - All buttons are clickable
   - Images load properly

4. **Performance check**:
   - Use tools like Google PageSpeed Insights
   - Optimize images if needed
   - Enable caching

## Alternative Installation: Using a Child Theme (Recommended)

### Why Use a Child Theme?
- Preserves your customizations when the parent theme updates
- Safer and more maintainable

### Steps:

1. **Create a child theme folder**:
   ```
   /wp-content/themes/your-theme-child/
   ```

2. **Create `style.css` in child theme**:
   ```css
   /*
   Theme Name: Your Theme Child
   Template: your-parent-theme
   */
   ```

3. **Create `functions.php` in child theme**:
   ```php
   <?php
   // Enqueue parent theme styles
   add_action('wp_enqueue_scripts', 'child_theme_enqueue_styles');
   function child_theme_enqueue_styles() {
       wp_enqueue_style('parent-style', get_template_directory_uri() . '/style.css');
   }
   
   // Add landing page functions here
   ```

4. **Upload all landing page files to the child theme**

5. **Activate the child theme** in WordPress admin

## Troubleshooting

### Template Not Appearing
- **Issue**: "Landing Page" template doesn't show in the dropdown
- **Solution**: 
  - Check file location (must be in theme root)
  - Verify template comment at top of file
  - Try refreshing WordPress admin

### Styles Not Loading
- **Issue**: Page looks broken or unstyled
- **Solution**:
  - Verify CSS file path in functions.php
  - Check file permissions (should be 644)
  - Clear browser and WordPress cache
  - Check browser console for 404 errors

### Forms Not Working
- **Issue**: Contact form doesn't submit
- **Solution**:
  - Verify form plugin is installed and active
  - Check shortcode is correct
  - Test SMTP email settings
  - Check spam folder

### Images Not Showing
- **Issue**: Placeholder images showing instead of real images
- **Solution**:
  - Upload images via WordPress Media Library
  - Copy image URL and paste in Landing Page Settings
  - Ensure images are publicly accessible

### Mobile View Issues
- **Issue**: Page doesn't look good on mobile
- **Solution**:
  - Clear cache
  - Test in actual device (not just browser resize)
  - Check CSS media queries
  - Optimize images for mobile

## File Structure Reference

```
your-theme/
├── landing-page.php              ← Main template file
├── functions.php                 ← Add landing page functions here
├── style.css                     ← Your theme's main stylesheet
└── assets/
    ├── css/
    │   └── landing-page.css      ← Landing page styles
    └── js/
        └── landing-page.js       ← Landing page JavaScript
```

## Next Steps

1. ✅ Customize colors to match your brand
2. ✅ Add your logo (Appearance → Customize → Site Identity)
3. ✅ Replace placeholder images with your own
4. ✅ Update all text content
5. ✅ Set up contact forms
6. ✅ Add Google Analytics
7. ✅ Test on all devices
8. ✅ Optimize images
9. ✅ Enable caching
10. ✅ Submit to search engines

## Support & Resources

- **WordPress Codex**: https://codex.wordpress.org/
- **Contact Form 7**: https://contactform7.com/
- **WPForms**: https://wpforms.com/
- **Google Fonts**: https://fonts.google.com/
- **Unsplash (Free Images)**: https://unsplash.com/

## Security Checklist

- [ ] Keep WordPress updated
- [ ] Use strong passwords
- [ ] Install security plugin (Wordfence, iThemes Security)
- [ ] Enable SSL certificate (HTTPS)
- [ ] Regular backups
- [ ] Limit login attempts
- [ ] Use two-factor authentication

---

**Need Help?** Review the main README.md file for detailed documentation.
