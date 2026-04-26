/**
 * 2 Nerds Portal - Main JavaScript
 * MVP 2026
 */

(function() {
    'use strict';
    
    // Mobile menu toggle
    const menuToggle = document.getElementById('menuToggle');
    const mainNav = document.getElementById('mainNav');
    
    if (menuToggle && mainNav) {
        menuToggle.addEventListener('click', function() {
            mainNav.classList.toggle('active');
        });
        
        // Close menu when clicking outside
        document.addEventListener('click', function(event) {
            if (!menuToggle.contains(event.target) && !mainNav.contains(event.target)) {
                mainNav.classList.remove('active');
            }
        });
    }
    
    // Lazy loading images (fallback se browser não suportar loading="lazy")
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver(function(entries, observer) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    if (img.dataset.src) {
                        img.src = img.dataset.src;
                        img.removeAttribute('data-src');
                        observer.unobserve(img);
                    }
                }
            });
        });
        
        document.querySelectorAll('img[data-src]').forEach(function(img) {
            imageObserver.observe(img);
        });
    }
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href === '#') return;
            
            const target = document.querySelector(href);
            if (target) {
                e.preventDefault();
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Add animation on scroll (fade in cards)
    const observeCards = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, {
        threshold: 0.1
    });
    
    // Apply animation to cards
    document.querySelectorAll('.card').forEach(function(card, index) {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = `all 0.4s ease ${index * 0.05}s`;
        observeCards.observe(card);
    });
    
    // External links - open in new tab
    document.querySelectorAll('a[href^="http"]').forEach(function(link) {
        if (!link.hostname.includes(window.location.hostname)) {
            link.setAttribute('target', '_blank');
            link.setAttribute('rel', 'noopener noreferrer');
        }
    });
    
    // Light/Dark mode toggle (preparado para MVP 2)
    const themeToggle = document.getElementById('themeToggle');
    if (themeToggle) {
        const currentTheme = localStorage.getItem('theme') || 'dark';
        document.body.classList.toggle('light-mode', currentTheme === 'light');
        
        themeToggle.addEventListener('click', function() {
            const isLight = document.body.classList.toggle('light-mode');
            localStorage.setItem('theme', isLight ? 'light' : 'dark');
        });
    }
    
    // Simple search functionality (client-side filter)
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        let searchTimeout;
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function() {
                const query = searchInput.value.toLowerCase();
                const cards = document.querySelectorAll('.card');
                
                cards.forEach(function(card) {
                    const title = card.querySelector('.card-title')?.textContent.toLowerCase() || '';
                    const excerpt = card.querySelector('.card-excerpt')?.textContent.toLowerCase() || '';
                    
                    if (title.includes(query) || excerpt.includes(query)) {
                        card.style.display = '';
                    } else {
                        card.style.display = 'none';
                    }
                });
            }, 300);
        });
    }
    
    // Share functionality
    function shareContent(title, url) {
        if (navigator.share) {
            navigator.share({
                title: title,
                url: url
            }).catch(function(err) {
                console.log('Error sharing:', err);
            });
        } else {
            // Fallback: copy to clipboard
            navigator.clipboard.writeText(url).then(function() {
                alert('Link copiado para a área de transferência!');
            });
        }
    }
    
    // Expose share function globally
    window.share2Nerds = shareContent;
    
    // Analytics placeholder (adicionar Google Analytics/Plausible no futuro)
    function trackPageView() {
        // gtag('config', 'GA_MEASUREMENT_ID', {
        //     page_path: window.location.pathname
        // });
    }
    
    // Track on page load
    trackPageView();
    
    console.log('🎮 2 Nerds Portal carregado!');
})();
