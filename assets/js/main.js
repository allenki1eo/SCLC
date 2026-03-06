// ========================================
// SCLC - Main JavaScript
// ========================================

// Initialize AOS (Animate On Scroll)
document.addEventListener('DOMContentLoaded', function () {
    AOS.init({
        duration: 800,
        easing: 'ease-out-cubic',
        once: true,
        offset: 100,
    });

    initMobileMenu();
    initNavbarScroll();
    initCounters();
});

// Mobile Menu Toggle
function initMobileMenu() {
    const menuToggle = document.getElementById('menuToggle');
    const mobileMenu = document.getElementById('mobileMenu');

    if (menuToggle && mobileMenu) {
        menuToggle.addEventListener('click', function () {
            mobileMenu.classList.toggle('hidden');
            const icon = menuToggle.querySelector('i');
            icon.classList.toggle('fa-bars');
            icon.classList.toggle('fa-times');
        });
    }
}

// Navbar Scroll Effect
function initNavbarScroll() {
    const navbar = document.getElementById('navbar');
    if (!navbar) return;

    window.addEventListener('scroll', function () {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
}

// Accordion Toggle
function toggleAccordion(btn) {
    const item = btn.closest('.accordion-item');
    const content = item.querySelector('.accordion-content');
    const icon = btn.querySelector('.accordion-icon');
    const allItems = document.querySelectorAll('.accordion-item');

    // Close all other items
    allItems.forEach(function (otherItem) {
        if (otherItem !== item) {
            const otherContent = otherItem.querySelector('.accordion-content');
            const otherIcon = otherItem.querySelector('.accordion-icon');
            otherContent.classList.add('hidden');
            otherContent.classList.remove('show');
            otherIcon.classList.remove('rotate-180');
            // Reset styling
            otherItem.classList.remove('bg-primary');
            otherItem.classList.add('bg-white', 'border', 'border-gray-100');
            var otherTitle = otherItem.querySelector('h3');
            var otherDesc = otherItem.querySelector('p');
            var otherItemIcon = otherItem.querySelector('.accordion-btn > div > i');
            if (otherTitle) otherTitle.classList.replace('text-white', 'text-secondary');
            if (otherDesc) otherDesc.classList.replace('text-gray-200', 'text-gray-500');
            if (otherItemIcon) {
                otherItemIcon.classList.replace('text-accent', 'text-primary');
            }
            if (otherIcon) {
                otherIcon.classList.replace('text-accent', 'text-primary');
            }
        }
    });

    // Toggle current item
    content.classList.toggle('hidden');
    content.classList.toggle('show');
    icon.classList.toggle('rotate-180');

    // Toggle active styling
    if (!content.classList.contains('hidden')) {
        item.classList.remove('bg-white', 'border', 'border-gray-100');
        item.classList.add('bg-primary');
        var title = item.querySelector('h3');
        var desc = btn.querySelector('div > div > p');
        var contentP = content.querySelector('p');
        var itemIcon = btn.querySelector('div > i');
        if (title) title.classList.replace('text-secondary', 'text-white');
        if (desc) desc.classList.replace('text-gray-500', 'text-gray-200');
        if (contentP) {
            contentP.classList.replace('text-gray-600', 'text-gray-200');
        }
        if (itemIcon) itemIcon.classList.replace('text-primary', 'text-accent');
        if (icon) icon.classList.replace('text-primary', 'text-accent');
    } else {
        item.classList.add('bg-white', 'border', 'border-gray-100');
        item.classList.remove('bg-primary');
        var title = item.querySelector('h3');
        var desc = btn.querySelector('div > div > p');
        var contentP = content.querySelector('p');
        var itemIcon = btn.querySelector('div > i');
        if (title) title.classList.replace('text-white', 'text-secondary');
        if (desc) desc.classList.replace('text-gray-200', 'text-gray-500');
        if (contentP) {
            contentP.classList.replace('text-gray-200', 'text-gray-600');
        }
        if (itemIcon) itemIcon.classList.replace('text-accent', 'text-primary');
        if (icon) icon.classList.replace('text-accent', 'text-primary');
    }
}

// Animated Counters
function initCounters() {
    const counters = document.querySelectorAll('[data-counter]');
    if (counters.length === 0) return;

    const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    counters.forEach(function (counter) {
        observer.observe(counter);
    });
}

function animateCounter(el) {
    const target = parseInt(el.getAttribute('data-counter'));
    const duration = 2000;
    const step = target / (duration / 16);
    let current = 0;

    function update() {
        current += step;
        if (current >= target) {
            el.textContent = target + '+';
            return;
        }
        el.textContent = Math.floor(current) + '+';
        requestAnimationFrame(update);
    }
    update();
}

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        var targetEl = document.querySelector(this.getAttribute('href'));
        if (targetEl) {
            targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
});
