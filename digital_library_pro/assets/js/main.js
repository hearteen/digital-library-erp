/**
 * Digital Library Pro - Main JavaScript
 * Focus: Micro-interactions, Animations & Responsiveness
 */

document.addEventListener('DOMContentLoaded', () => {

    // --- 1. Mobile Menu Animation Logic ---
    // Iniku apps-la vara maari smooth slide effect tharum
    const menuToggle = document.querySelector('.navbar-toggler');
    const navbarCollapse = document.querySelector('#navbarNav');

    if (menuToggle && navbarCollapse) {
        menuToggle.addEventListener('click', () => {
            // Namma CSS-la create panna animation class-ah toggle pannuvom
            navbarCollapse.classList.toggle('show-animate');
        });
    }

    // --- 2. Button Scale & Ripple (Micro-interactions) ---
    // User click pannum podhu oru tactile feel tharuvom
    const allButtons = document.querySelectorAll('.btn, .btn-accent, .btn-custom');
    
    allButtons.forEach(btn => {
        btn.addEventListener('mousedown', () => {
            btn.style.transform = 'scale(0.95)';
            btn.style.transition = 'transform 0.1s ease';
        });

        btn.addEventListener('mouseup', () => {
            btn.style.transform = 'scale(1)';
        });

        btn.addEventListener('mouseleave', () => {
            btn.style.transform = 'scale(1)';
        });
    });

    // --- 3. Scroll Reveal Animation (Intersection Observer) ---
    // Cards scroll panna panna mela slide aagi varum
    const observerOptions = {
        threshold: 0.15,
        rootMargin: '0px 0px -50px 0px'
    };

    const scrollObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-up');
                // Oru thadava animate aana podhum
                scrollObserver.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Apply observer to cards and sections
    const animateElements = document.querySelectorAll('.highlight-card, .hero-arch, section h2');
    animateElements.forEach(el => {
        scrollObserver.observe(el);
    });

    // --- 4. Smart Navbar (Visual Polishing on Scroll) ---
    const navbar = document.querySelector('.navbar');
    
    window.addEventListener('scroll', () => {
        if (window.scrollY > 80) {
            navbar.style.padding = '12px 0';
            navbar.style.background = 'rgba(27, 60, 51, 0.98)'; // Deep Forest Green with slight glass effect
            navbar.style.boxShadow = '0 10px 30px rgba(0,0,0,0.15)';
            navbar.style.backdropFilter = 'blur(10px)'; // Modern Glassmorphism
        } else {
            navbar.style.padding = '20px 0';
            navbar.style.background = 'var(--primary-green)';
            navbar.style.boxShadow = 'none';
            navbar.style.backdropFilter = 'none';
        }
    });

    // --- 5. Tooltip/Hover Effect for National Hub (Optional) ---
    // Simple console log to confirm JS is working fine
    console.log("🌱 Digital Library UI Engine Active");
});