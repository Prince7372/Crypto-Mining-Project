// CryptoMine Pro - Main JavaScript

document.addEventListener('DOMContentLoaded', function() {
    
    // ========== SCROLL ANIMATIONS ==========
    const initScrollAnimations = () => {
        // Elements to animate on scroll
        const animateSelectors = [
            '.product-card',
            '.trust-badge',
            '.service-card',
            '.section-title',
            '.section-subtitle',
            '.scroll-animate',
            '.contact-form',
            '.product-detail-image'
        ];
        
        const animateElements = document.querySelectorAll(animateSelectors.join(','));
        
        if ('IntersectionObserver' in window) {
            const animateObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animated');
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, { 
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            });

            animateElements.forEach(el => {
                // Set initial state for scroll animation
                if (!el.classList.contains('animated')) {
                    el.style.opacity = '0';
                    el.style.transform = 'translateY(30px)';
                    el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                }
                animateObserver.observe(el);
            });
        } else {
            // Fallback - show all elements
            animateElements.forEach(el => {
                el.style.opacity = '1';
                el.style.transform = 'translateY(0)';
            });
        }
    };

    // ========== STAGGERED GRID ANIMATIONS ==========
    const initStaggeredAnimations = () => {
        const productGrids = document.querySelectorAll('.product-grid');
        
        productGrids.forEach(grid => {
            const items = grid.querySelectorAll('.product-item');
            
            if ('IntersectionObserver' in window) {
                const gridObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            const gridItems = entry.target.querySelectorAll('.product-item');
                            gridItems.forEach((item, index) => {
                                setTimeout(() => {
                                    const card = item.querySelector('.product-card');
                                    if (card) {
                                        card.style.opacity = '1';
                                        card.style.transform = 'translateY(0)';
                                    }
                                }, index * 100);
                            });
                            gridObserver.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.1 });

                // Set initial state
                items.forEach(item => {
                    const card = item.querySelector('.product-card');
                    if (card) {
                        card.style.opacity = '0';
                        card.style.transform = 'translateY(30px)';
                        card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    }
                });

                gridObserver.observe(grid);
            }
        });
    };

    // ========== COUNTER ANIMATION ==========
    const initCounterAnimation = () => {
        const counters = document.querySelectorAll('.counter');
        
        counters.forEach(counter => {
            const target = parseInt(counter.getAttribute('data-target'));
            const duration = 2000;
            const step = target / (duration / 16);
            let current = 0;
            
            const updateCounter = () => {
                current += step;
                if (current < target) {
                    counter.textContent = Math.floor(current);
                    requestAnimationFrame(updateCounter);
                } else {
                    counter.textContent = target;
                }
            };
            
            if ('IntersectionObserver' in window) {
                const counterObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            updateCounter();
                            counterObserver.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.5 });
                
                counterObserver.observe(counter);
            }
        });
    };

    // ========== PARALLAX EFFECT ==========
    const initParallax = () => {
        const heroSection = document.querySelector('.hero-section');
        if (heroSection) {
            window.addEventListener('scroll', () => {
                const scrolled = window.pageYOffset;
                const heroIcon = heroSection.querySelector('.fa-microchip');
                if (heroIcon && scrolled < 600) {
                    heroIcon.style.transform = `translateY(${scrolled * 0.3}px) rotate(${scrolled * 0.05}deg)`;
                }
            });
        }
    };

    // ========== NAVBAR SCROLL EFFECT ==========
    const initNavbarScroll = () => {
        const navbar = document.querySelector('.navbar');
        if (navbar) {
            window.addEventListener('scroll', () => {
                if (window.scrollY > 50) {
                    navbar.classList.add('navbar-scrolled');
                    navbar.style.boxShadow = '0 2px 20px rgba(0,0,0,0.1)';
                    navbar.style.background = 'rgba(255,255,255,0.98)';
                } else {
                    navbar.classList.remove('navbar-scrolled');
                    navbar.style.boxShadow = 'none';
                    navbar.style.background = '';
                }
            });
        }
    };

    // ========== LAZY LOADING IMAGES ==========
    const lazyImages = document.querySelectorAll('img.lazy');
    
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.add('loaded');
                    observer.unobserve(img);
                }
            });
        });

        lazyImages.forEach(img => imageObserver.observe(img));
    } else {
        lazyImages.forEach(img => {
            img.src = img.dataset.src;
            img.classList.add('loaded');
        });
    }

    // ========== PRODUCT SEARCH ==========
    const searchInput = document.getElementById('productSearch');
    if (searchInput) {
        searchInput.addEventListener('input', debounce(function() {
            const searchTerm = this.value.toLowerCase();
            const products = document.querySelectorAll('.product-card');
            
            products.forEach(product => {
                const name = product.querySelector('.product-name').textContent.toLowerCase();
                if (name.includes(searchTerm)) {
                    product.closest('.product-item').style.display = '';
                } else {
                    product.closest('.product-item').style.display = 'none';
                }
            });
        }, 300));
    }

    // ========== ENQUIRY FORM VALIDATION ==========
    const enquiryForm = document.getElementById('enquiryForm');
    if (enquiryForm) {
        enquiryForm.addEventListener('submit', function(e) {
            const phone = document.getElementById('phone').value;
            const phoneRegex = /^[\d\s\-\+\(\)]{10,}$/;
            
            if (!phoneRegex.test(phone)) {
                e.preventDefault();
                alert('Please enter a valid phone number');
                return false;
            }
        });
    }

    // ========== SMOOTH SCROLL ==========
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // ========== BUTTON RIPPLE EFFECT ==========
    const initRippleEffect = () => {
        document.querySelectorAll('.btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                const ripple = document.createElement('span');
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = e.clientX - rect.left - size / 2;
                const y = e.clientY - rect.top - size / 2;
                
                ripple.style.cssText = `
                    position: absolute;
                    width: ${size}px;
                    height: ${size}px;
                    left: ${x}px;
                    top: ${y}px;
                    background: rgba(255,255,255,0.3);
                    border-radius: 50%;
                    transform: scale(0);
                    animation: ripple 0.6s ease-out;
                    pointer-events: none;
                `;
                
                this.style.position = 'relative';
                this.style.overflow = 'hidden';
                this.appendChild(ripple);
                
                setTimeout(() => ripple.remove(), 600);
            });
        });
    };

    // ========== IMAGE HOVER ZOOM ==========
    const initImageHover = () => {
        document.querySelectorAll('.product-image img').forEach(img => {
            img.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.1)';
            });
            img.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1)';
            });
        });
    };

    // Initialize all animations
    initScrollAnimations();
    initStaggeredAnimations();
    initCounterAnimation();
    initParallax();
    initNavbarScroll();
    initRippleEffect();
    initImageHover();
});

// Debounce function
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func.apply(this, args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Format price
function formatPrice(price) {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD'
    }).format(price);
}
