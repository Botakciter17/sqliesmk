/**
 * SMK Tunas Harapan Pati - Main JavaScript
 */

document.addEventListener('DOMContentLoaded', function () {
    // Initialize all features
    initMobileMenu();
    initHeroSlider();
    initScrollAnimations();
    initStatsCounter();
});

/**
 * Mobile Menu Toggle
 */
function initMobileMenu() {
    const menuToggle = document.querySelector('.menu-toggle');
    const nav = document.querySelector('.nav');

    if (menuToggle && nav) {
        menuToggle.addEventListener('click', function () {
            nav.classList.toggle('active');

            // Toggle icon
            const icon = menuToggle.querySelector('i');
            if (nav.classList.contains('active')) {
                icon.classList.remove('bx-menu-alt-right');
                icon.classList.add('bx-x');
            } else {
                icon.classList.remove('bx-x');
                icon.classList.add('bx-menu-alt-right');
            }
        });

        // Close menu when clicking outside
        document.addEventListener('click', function (e) {
            if (!nav.contains(e.target) && !menuToggle.contains(e.target)) {
                nav.classList.remove('active');
                const icon = menuToggle.querySelector('i');
                icon.classList.remove('bx-x');
                icon.classList.add('bx-menu-alt-right');
            }
        });
    }
}

/**
 * Hero Background Slider
 */
function initHeroSlider() {
    const slides = document.querySelectorAll('.hero-bg img');
    if (slides.length === 0) return;

    let currentSlide = 0;

    // Show first slide
    slides[0].classList.add('active');

    // Auto-advance slides
    setInterval(function () {
        slides[currentSlide].classList.remove('active');
        currentSlide = (currentSlide + 1) % slides.length;
        slides[currentSlide].classList.add('active');
    }, 5000);
}

/**
 * Scroll Animations using Intersection Observer
 */
function initScrollAnimations() {
    const animatedElements = document.querySelectorAll('.animate-on-scroll');

    if (animatedElements.length === 0) return;

    const observerOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.1
    };

    const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                // Optionally unobserve after animation
                // observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    animatedElements.forEach(function (el) {
        observer.observe(el);
    });
}

/**
 * Statistics Counter Animation
 */
function initStatsCounter() {
    const statValues = document.querySelectorAll('.stat-value');

    if (statValues.length === 0) return;

    const observerOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.5
    };

    const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting && !entry.target.dataset.counted) {
                entry.target.dataset.counted = 'true';
                animateCounter(entry.target);
            }
        });
    }, observerOptions);

    statValues.forEach(function (el) {
        observer.observe(el);
    });
}

/**
 * Animate a single counter element
 */
function animateCounter(element) {
    const finalValue = element.dataset.value;
    const isPercentage = finalValue.includes('%');
    const numericValue = parseInt(finalValue.replace(/[^0-9]/g, ''));

    if (isNaN(numericValue)) {
        // Non-numeric value (like 'A' for accreditation)
        element.textContent = finalValue;
        return;
    }

    const duration = 2000; // 2 seconds
    const startTime = performance.now();

    function updateCounter(currentTime) {
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);

        // Easing function (ease-out)
        const easeOut = 1 - Math.pow(1 - progress, 3);

        const currentValue = Math.floor(numericValue * easeOut);
        element.textContent = currentValue + (isPercentage ? '%' : '');

        if (progress < 1) {
            requestAnimationFrame(updateCounter);
        } else {
            element.textContent = finalValue;
        }
    }

    requestAnimationFrame(updateCounter);
}

/**
 * Smooth scroll for anchor links
 */
document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
    anchor.addEventListener('click', function (e) {
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            e.preventDefault();
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});
