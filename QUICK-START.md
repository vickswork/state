# Quick Start Guide - WordPress Landing Page

## 🚀 Get Started in 5 Minutes

### Step 1: Upload Files (2 minutes)
```
1. Connect via FTP to: /wp-content/themes/your-theme/
2. Upload landing-page.php to theme root
3. Upload CSS to assets/css/landing-page.css
4. Upload JS to assets/js/landing-page.js
5. Add functions code to your functions.php
```

### Step 2: Create Page (1 minute)
```
1. WordPress Admin → Pages → Add New
2. Title: "Home" or "Welcome"
3. Template: Select "Landing Page"
4. Publish
```

### Step 3: Customize (2 minutes)
```
1. Scroll to "Landing Page Settings"
2. Fill in:
   - Hero Title
   - Hero Subtitle
   - Upload Hero Image
3. Update page
```

## 📁 File Locations

```
your-theme/
├── landing-page.php              ← Root directory
├── functions.php                 ← Add code to existing file
└── assets/
    ├── css/
    │   └── landing-page.css      
    └── js/
        └── landing-page.js       
```

## 🎨 Customize Colors (30 seconds)

Edit `assets/css/landing-page.css`, line ~15:

```css
:root {
  --primary-color: #4f46e5;    ← Change this
  --secondary-color: #10b981;  ← Change this
  --accent-color: #f59e0b;     ← Change this
}
```

## ✅ Checklist

- [ ] Files uploaded
- [ ] New page created with Landing Page template
- [ ] Page published
- [ ] Colors customized
- [ ] Content updated
- [ ] Images replaced
- [ ] Contact form added
- [ ] Tested on mobile
- [ ] Ready to launch!

## 🆘 Common Issues

### Template not showing?
→ Check file is in theme root directory
→ Refresh WordPress admin

### Styles not loading?
→ Clear cache (browser + WordPress)
→ Check file paths in functions.php

### Form not working?
→ Install Contact Form 7 plugin
→ Create form and add shortcode

## 📚 Need More Help?

- **Full Documentation**: README.md
- **Installation Guide**: INSTALLATION.md
- **Customization**: CUSTOMIZATION-GUIDE.md

## 🎯 Pro Tips

1. **Use Child Theme** for safer customization
2. **Optimize Images** before uploading (use TinyPNG.com)
3. **Install Caching** plugin for better performance
4. **Add SSL Certificate** for HTTPS
5. **Test on Real Devices** not just browser resize

## 📱 Recommended Plugins

- **Contact Form 7** - Free forms
- **Yoast SEO** - SEO optimization  
- **Smush** - Image optimization
- **WP Super Cache** - Performance
- **Wordfence** - Security

## 🌐 Going Live Checklist

- [ ] SSL certificate installed (HTTPS)
- [ ] Google Analytics added
- [ ] Meta tags optimized
- [ ] Images optimized
- [ ] Caching enabled
- [ ] Backup created
- [ ] Mobile tested
- [ ] Forms tested
- [ ] Links checked
- [ ] Contact info updated

---

**That's it!** You now have a professional landing page. 🎉
