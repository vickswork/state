/**
 * Landing Page JavaScript
 * Interactive elements and smooth scrolling
 */

(function() {
  'use strict';

  // Wait for DOM to be fully loaded
  document.addEventListener('DOMContentLoaded', function() {
    
    // ===========================
    // Smooth Scrolling for Anchor Links
    // ===========================
    const smoothScrollLinks = document.querySelectorAll('a[href^="#"]');
    
    smoothScrollLinks.forEach(link => {
      link.addEventListener('click', function(e) {
        const targetId = this.getAttribute('href');
        
        // Skip if it's just "#"
        if (targetId === '#') return;
        
        const targetElement = document.querySelector(targetId);
        
        if (targetElement) {
          e.preventDefault();
          
          // Get the offset for fixed header
          const navHeight = document.querySelector('.landing-nav')?.offsetHeight || 0;
          const targetPosition = targetElement.offsetTop - navHeight;
          
          window.scrollTo({
            top: targetPosition,
            behavior: 'smooth'
          });
        }
      });
    });

    // ===========================
    // Sticky Navigation Shadow on Scroll
    // ===========================
    const nav = document.querySelector('.landing-nav');
    
    if (nav) {
      window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
          nav.style.boxShadow = '0 2px 10px rgba(0, 0, 0, 0.1)';
        } else {
          nav.style.boxShadow = 'none';
        }
      });
    }

    // ===========================
    // Animate Elements on Scroll (Intersection Observer)
    // ===========================
    const animateOnScroll = () => {
      const elements = document.querySelectorAll('.feature-card, .testimonial-card, .benefit-row');
      
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('animate-fade-in');
            observer.unobserve(entry.target);
          }
        });
      }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
      });
      
      elements.forEach(element => {
        observer.observe(element);
      });
    };
    
    animateOnScroll();

    // ===========================
    // Form Validation (if using default form)
    // ===========================
    const contactForm = document.querySelector('.contact-form');
    
    if (contactForm) {
      contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const emailInput = this.querySelector('input[type="email"]');
        const email = emailInput.value.trim();
        
        // Basic email validation
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        
        if (!emailRegex.test(email)) {
          showMessage('Please enter a valid email address', 'error');
          emailInput.focus();
          return;
        }
        
        // Show loading state
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.textContent;
        submitBtn.textContent = 'Processing...';
        submitBtn.disabled = true;
        
        // Simulate form submission (replace with actual AJAX call)
        setTimeout(() => {
          showMessage('Thank you! We\'ll be in touch soon.', 'success');
          emailInput.value = '';
          submitBtn.textContent = originalText;
          submitBtn.disabled = false;
        }, 1500);
      });
    }

    // ===========================
    // Message Display Helper
    // ===========================
    function showMessage(message, type) {
      // Remove existing message if any
      const existingMessage = document.querySelector('.form-message');
      if (existingMessage) {
        existingMessage.remove();
      }
      
      // Create new message element
      const messageEl = document.createElement('div');
      messageEl.className = `form-message ${type}`;
      messageEl.textContent = message;
      
      // Style the message
      Object.assign(messageEl.style, {
        padding: '1rem',
        marginTop: '1rem',
        borderRadius: '0.5rem',
        textAlign: 'center',
        fontWeight: '500',
        backgroundColor: type === 'success' ? '#10b981' : '#ef4444',
        color: 'white'
      });
      
      // Insert after form
      const form = document.querySelector('.contact-form');
      if (form) {
        form.parentNode.insertBefore(messageEl, form.nextSibling);
        
        // Remove message after 5 seconds
        setTimeout(() => {
          messageEl.remove();
        }, 5000);
      }
    }

    // ===========================
    // Counter Animation for Stats
    // ===========================
    const animateCounters = () => {
      const counters = document.querySelectorAll('.stat-number');
      
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            const target = entry.target;
            const text = target.textContent;
            
            // Extract number from text (e.g., "10K+" -> 10)
            const match = text.match(/(\d+\.?\d*)/);
            if (match) {
              const endValue = parseFloat(match[1]);
              const suffix = text.replace(match[0], '');
              
              animateValue(target, 0, endValue, 2000, suffix);
              observer.unobserve(target);
            }
          }
        });
      }, {
        threshold: 0.5
      });
      
      counters.forEach(counter => {
        observer.observe(counter);
      });
    };
    
    function animateValue(element, start, end, duration, suffix = '') {
      const range = end - start;
      const increment = range / (duration / 16); // ~60fps
      let current = start;
      
      const timer = setInterval(() => {
        current += increment;
        if (current >= end) {
          element.textContent = end + suffix;
          clearInterval(timer);
        } else {
          element.textContent = Math.floor(current) + suffix;
        }
      }, 16);
    }
    
    animateCounters();

    // ===========================
    // Mobile Menu Toggle (if needed)
    // ===========================
    const createMobileMenu = () => {
      const nav = document.querySelector('.landing-nav');
      if (!nav) return;
      
      // Check if we need a mobile menu
      const navLinks = nav.querySelectorAll('a');
      if (navLinks.length > 3) {
        // Add mobile menu toggle button
        const menuBtn = document.createElement('button');
        menuBtn.className = 'mobile-menu-toggle';
        menuBtn.innerHTML = '☰';
        menuBtn.setAttribute('aria-label', 'Toggle menu');
        
        // Style the button
        Object.assign(menuBtn.style, {
          display: 'none',
          background: 'none',
          border: 'none',
          fontSize: '1.5rem',
          cursor: 'pointer',
          padding: '0.5rem'
        });
        
        // Add to nav
        const navWrapper = nav.querySelector('.nav-wrapper');
        if (navWrapper) {
          navWrapper.appendChild(menuBtn);
        }
        
        // Show on mobile
        const mediaQuery = window.matchMedia('(max-width: 768px)');
        const handleMobileMenu = (e) => {
          menuBtn.style.display = e.matches ? 'block' : 'none';
        };
        
        mediaQuery.addListener(handleMobileMenu);
        handleMobileMenu(mediaQuery);
      }
    };
    
    createMobileMenu();

    // ===========================
    // Lazy Load Images
    // ===========================
    const lazyLoadImages = () => {
      const images = document.querySelectorAll('img[data-src]');
      
      const imageObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            const img = entry.target;
            img.src = img.dataset.src;
            img.removeAttribute('data-src');
            imageObserver.unobserve(img);
          }
        });
      });
      
      images.forEach(img => {
        imageObserver.observe(img);
      });
    };
    
    lazyLoadImages();

    // ===========================
    // Track CTA Button Clicks (Analytics)
    // ===========================
    const trackCTAClicks = () => {
      const ctaButtons = document.querySelectorAll('.btn-primary');
      
      ctaButtons.forEach(btn => {
        btn.addEventListener('click', function() {
          // Send event to analytics (Google Analytics example)
          if (typeof gtag !== 'undefined') {
            gtag('event', 'cta_click', {
              'event_category': 'engagement',
              'event_label': this.textContent.trim(),
              'value': 1
            });
          }
          
          // Or Facebook Pixel
          if (typeof fbq !== 'undefined') {
            fbq('track', 'Lead');
          }
          
          // Console log for debugging
          console.log('CTA clicked:', this.textContent.trim());
        });
      });
    };
    
    trackCTAClicks();

    // ===========================
    // Add Loading State to External Links
    // ===========================
    const handleExternalLinks = () => {
      const externalLinks = document.querySelectorAll('a[href^="http"]');
      
      externalLinks.forEach(link => {
        // Add external link indicator
        if (!link.hostname.includes(window.location.hostname)) {
          link.setAttribute('target', '_blank');
          link.setAttribute('rel', 'noopener noreferrer');
        }
      });
    };
    
    handleExternalLinks();

    // ===========================
    // Performance Monitoring
    // ===========================
    if (window.performance && window.performance.timing) {
      window.addEventListener('load', function() {
        const perfData = window.performance.timing;
        const pageLoadTime = perfData.loadEventEnd - perfData.navigationStart;
        
        console.log('Landing page loaded in:', pageLoadTime + 'ms');
        
        // Send to analytics if needed
        if (typeof gtag !== 'undefined') {
          gtag('event', 'timing_complete', {
            'name': 'load',
            'value': pageLoadTime,
            'event_category': 'Landing Page'
          });
        }
      });
    }

    // ===========================
    // Cookie Consent Banner (Optional)
    // ===========================
    const showCookieConsent = () => {
      // Check if user has already consented
      if (localStorage.getItem('cookieConsent')) {
        return;
      }
      
      // Create banner
      const banner = document.createElement('div');
      banner.className = 'cookie-consent';
      banner.innerHTML = `
        <div class="cookie-content">
          <p>We use cookies to improve your experience. By continuing to use this site, you accept our use of cookies.</p>
          <button class="btn btn-primary btn-sm">Accept</button>
        </div>
      `;
      
      // Style the banner
      Object.assign(banner.style, {
        position: 'fixed',
        bottom: '0',
        left: '0',
        right: '0',
        backgroundColor: '#111827',
        color: 'white',
        padding: '1rem',
        zIndex: '9999',
        boxShadow: '0 -2px 10px rgba(0, 0, 0, 0.1)'
      });
      
      document.body.appendChild(banner);
      
      // Handle accept button
      banner.querySelector('button').addEventListener('click', function() {
        localStorage.setItem('cookieConsent', 'true');
        banner.remove();
      });
    };
    
    // Uncomment to enable cookie consent
    // showCookieConsent();

    console.log('Landing page JavaScript initialized');
  });

})();
