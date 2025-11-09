# Landing Page Customization Guide

## Table of Contents
1. [Customizing Colors](#customizing-colors)
2. [Changing Typography](#changing-typography)
3. [Modifying Sections](#modifying-sections)
4. [Adding New Sections](#adding-new-sections)
5. [Responsive Design](#responsive-design)
6. [Advanced Customizations](#advanced-customizations)

---

## Customizing Colors

### Method 1: Using CSS Variables (Recommended)

Edit `assets/css/landing-page.css` and modify the `:root` section:

```css
:root {
  /* Primary Brand Colors */
  --primary-color: #4f46e5;        /* Main brand color */
  --primary-dark: #4338ca;         /* Darker shade for hovers */
  --primary-light: #6366f1;        /* Lighter shade for accents */
  
  /* Secondary Colors */
  --secondary-color: #10b981;      /* Success/positive actions */
  --accent-color: #f59e0b;         /* Call-to-action highlights */
  
  /* Text Colors */
  --text-primary: #111827;         /* Main text */
  --text-secondary: #6b7280;       /* Secondary text */
  --text-light: #9ca3af;           /* Light text */
  
  /* Background Colors */
  --bg-primary: #ffffff;           /* Main background */
  --bg-secondary: #f9fafb;         /* Alternate sections */
  --bg-dark: #111827;              /* Footer background */
}
```

### Color Scheme Examples

#### Blue Modern
```css
--primary-color: #3b82f6;
--secondary-color: #10b981;
--accent-color: #f59e0b;
```

#### Purple Gradient
```css
--primary-color: #8b5cf6;
--secondary-color: #ec4899;
--accent-color: #f59e0b;
```

#### Professional Gray
```css
--primary-color: #374151;
--secondary-color: #059669;
--accent-color: #dc2626;
```

#### Tech Startup
```css
--primary-color: #6366f1;
--secondary-color: #14b8a6;
--accent-color: #f97316;
```

---

## Changing Typography

### Google Fonts

1. **Choose fonts** from [Google Fonts](https://fonts.google.com/)

2. **Update the import** in `landing-page.php` (in the `<head>` section):

```html
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;900&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
```

3. **Update CSS variables** in `landing-page.css`:

```css
:root {
  --font-primary: 'Open Sans', sans-serif;
  --font-heading: 'Poppins', sans-serif;
}
```

### Font Pairing Suggestions

#### Modern & Clean
```css
--font-heading: 'Montserrat', sans-serif;
--font-primary: 'Open Sans', sans-serif;
```

#### Elegant & Professional
```css
--font-heading: 'Playfair Display', serif;
--font-primary: 'Source Sans Pro', sans-serif;
```

#### Tech & Minimal
```css
--font-heading: 'Space Grotesk', sans-serif;
--font-primary: 'Inter', sans-serif;
```

### Adjusting Font Sizes

In `landing-page.css`, modify the clamp values for responsive sizing:

```css
h1 {
  font-size: clamp(2rem, 5vw, 3.5rem);
  /* clamp(min, preferred, max) */
}
```

---

## Modifying Sections

### Hero Section

#### Change Layout
In `landing-page.php`, find the `.hero-content` div:

```php
<!-- Two Column Layout (Default) -->
<div class="hero-content">
  <div class="hero-text">...</div>
  <div class="hero-image">...</div>
</div>

<!-- Full Width Centered Layout -->
<div class="hero-content" style="grid-template-columns: 1fr; text-align: center; max-width: 800px; margin: 0 auto;">
  <div class="hero-text">...</div>
</div>
```

#### Customize Stats
Modify the numbers and labels:

```php
<div class="hero-stats">
  <div class="stat-item">
    <span class="stat-number">10K+</span>
    <span class="stat-label">Happy Customers</span>
  </div>
  <!-- Add more stats -->
</div>
```

### Features Section

#### Change Grid Columns
In `landing-page.css`, modify the grid:

```css
/* 3 Columns (Default) */
.features-grid {
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
}

/* 2 Columns */
.features-grid {
  grid-template-columns: repeat(2, 1fr);
}

/* 4 Columns */
.features-grid {
  grid-template-columns: repeat(4, 1fr);
}
```

#### Add More Features
In `landing-page.php`, copy a feature card and modify:

```php
<div class="feature-card">
  <div class="feature-icon">
    <!-- Add your SVG icon -->
  </div>
  <h3 class="feature-title">Your Feature</h3>
  <p class="feature-description">Description here</p>
</div>
```

### Testimonials Section

#### Change Layout to Slider
Replace the grid with a slider container:

```html
<div class="testimonials-slider">
  <!-- Add slider library like Swiper.js -->
</div>
```

#### Add More Testimonials
Copy and paste testimonial cards:

```php
<div class="testimonial-card">
  <div class="testimonial-rating">★★★★★</div>
  <p class="testimonial-text">"Your testimonial here"</p>
  <div class="testimonial-author">
    <div class="author-avatar">JD</div>
    <div class="author-info">
      <div class="author-name">John Doe</div>
      <div class="author-position">CEO, Company</div>
    </div>
  </div>
</div>
```

---

## Adding New Sections

### Pricing Section Example

1. **Add HTML** to `landing-page.php` (after Features Section):

```php
<!-- Pricing Section -->
<section class="pricing-section" id="pricing">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">Simple Pricing</h2>
      <p class="section-subtitle">Choose the plan that's right for you</p>
    </div>
    <div class="pricing-grid">
      <div class="pricing-card">
        <h3>Starter</h3>
        <div class="price">$29<span>/mo</span></div>
        <ul class="pricing-features">
          <li>Feature 1</li>
          <li>Feature 2</li>
          <li>Feature 3</li>
        </ul>
        <a href="#" class="btn btn-outline">Get Started</a>
      </div>
      <!-- Add more pricing cards -->
    </div>
  </div>
</section>
```

2. **Add CSS** to `landing-page.css`:

```css
.pricing-section {
  padding: var(--spacing-3xl) 0;
  background-color: var(--bg-primary);
}

.pricing-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: var(--spacing-xl);
}

.pricing-card {
  padding: var(--spacing-xl);
  background-color: white;
  border: 2px solid var(--border-color);
  border-radius: var(--radius-lg);
  text-align: center;
  transition: all var(--transition-normal);
}

.pricing-card:hover {
  border-color: var(--primary-color);
  transform: translateY(-5px);
  box-shadow: var(--shadow-xl);
}

.price {
  font-size: 3rem;
  font-weight: 700;
  color: var(--primary-color);
  margin: var(--spacing-md) 0;
}

.price span {
  font-size: 1.5rem;
  color: var(--text-secondary);
}

.pricing-features {
  list-style: none;
  margin: var(--spacing-lg) 0;
  text-align: left;
}

.pricing-features li {
  padding: var(--spacing-sm) 0;
  border-bottom: 1px solid var(--border-color);
}
```

### FAQ Section Example

```php
<!-- FAQ Section -->
<section class="faq-section" id="faq">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">Frequently Asked Questions</h2>
    </div>
    <div class="faq-list">
      <div class="faq-item">
        <h3 class="faq-question">How does it work?</h3>
        <p class="faq-answer">Answer here...</p>
      </div>
      <!-- Add more FAQs -->
    </div>
  </div>
</section>
```

---

## Responsive Design

### Breakpoints

The landing page uses these responsive breakpoints:

```css
/* Desktop: Default styles */

/* Laptop */
@media (max-width: 1024px) {
  /* Styles for laptops */
}

/* Tablet */
@media (max-width: 768px) {
  /* Styles for tablets */
}

/* Mobile */
@media (max-width: 480px) {
  /* Styles for mobile phones */
}
```

### Mobile-First Approach

For better performance, consider mobile-first:

```css
/* Mobile styles (default) */
.hero-content {
  display: block;
}

/* Desktop styles */
@media (min-width: 768px) {
  .hero-content {
    display: grid;
    grid-template-columns: 1fr 1fr;
  }
}
```

### Testing Responsive Design

1. **Browser DevTools**: Press F12 and toggle device toolbar
2. **Real Devices**: Test on actual phones/tablets
3. **Online Tools**: Use responsivedesignchecker.com
4. **BrowserStack**: Test across multiple devices

---

## Advanced Customizations

### Adding Animations

#### CSS Animations

```css
@keyframes slideInUp {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.hero-title {
  animation: slideInUp 0.8s ease-out;
}
```

#### Scroll Animations (Already Included)

The JavaScript file includes Intersection Observer for scroll animations. Add the class:

```html
<div class="feature-card animate-on-scroll">
  <!-- Content -->
</div>
```

### Video Background

Replace hero section background with video:

```html
<section class="hero-section">
  <video autoplay muted loop class="hero-video">
    <source src="your-video.mp4" type="video/mp4">
  </video>
  <div class="hero-overlay"></div>
  <div class="container">
    <!-- Content -->
  </div>
</section>
```

```css
.hero-section {
  position: relative;
  overflow: hidden;
}

.hero-video {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  z-index: -2;
}

.hero-overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.5);
  z-index: -1;
}
```

### Gradient Backgrounds

```css
.hero-section {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

/* Or use mesh gradient */
.hero-section {
  background: 
    radial-gradient(at 40% 20%, hsla(28,100%,74%,1) 0px, transparent 50%),
    radial-gradient(at 80% 0%, hsla(189,100%,56%,1) 0px, transparent 50%),
    radial-gradient(at 0% 50%, hsla(355,100%,93%,1) 0px, transparent 50%);
}
```

### Parallax Effect

```javascript
// Add to landing-page.js
window.addEventListener('scroll', function() {
  const scrolled = window.pageYOffset;
  const parallax = document.querySelector('.hero-image');
  if (parallax) {
    parallax.style.transform = `translateY(${scrolled * 0.5}px)`;
  }
});
```

### Custom Icons (Font Awesome)

1. **Add Font Awesome** to `landing-page.php`:

```html
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
```

2. **Use icons**:

```html
<div class="feature-icon">
  <i class="fas fa-rocket"></i>
</div>
```

---

## Tips for Replicating a Specific Site

### 1. Analyze the Target Site

- **Use Browser DevTools**: Inspect colors, fonts, spacing
- **Take Screenshots**: Capture each section
- **Measure Dimensions**: Note widths, heights, gaps
- **Extract Assets**: Download images (if legal/allowed)

### 2. Extract Design Tokens

- **Colors**: Use color picker extensions
- **Fonts**: Check computed styles in DevTools
- **Spacing**: Measure margins and padding
- **Shadows**: Copy box-shadow values
- **Border Radius**: Note corner roundness

### 3. Replicate Section by Section

1. Start with layout structure
2. Add content
3. Apply styling
4. Add interactions
5. Test responsiveness

### 4. Tools to Help

- **ColorZilla**: Extract colors from any website
- **WhatFont**: Identify fonts
- **CSS Scan**: Copy styles instantly
- **VisBug**: Visual editing in browser

---

## Common Customization Requests

### Full-Width Sections

```css
.section-full-width {
  margin-left: calc(50% - 50vw);
  margin-right: calc(50% - 50vw);
  padding-left: calc(50vw - 50%);
  padding-right: calc(50vw - 50%);
}
```

### Sticky CTA Button

```css
.sticky-cta {
  position: fixed;
  bottom: 20px;
  right: 20px;
  z-index: 1000;
  box-shadow: var(--shadow-xl);
}
```

### Dark Mode Toggle

```css
[data-theme="dark"] {
  --primary-color: #818cf8;
  --bg-primary: #1f2937;
  --bg-secondary: #111827;
  --text-primary: #f9fafb;
  --text-secondary: #d1d5db;
}
```

---

**Need Help?** Check the main README.md or INSTALLATION.md files for more information.
