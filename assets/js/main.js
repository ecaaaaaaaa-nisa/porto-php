document.addEventListener('DOMContentLoaded', () => {
    // 1. Sticky Navbar on Scroll
    const navbar = document.querySelector('.navbar');
    if (navbar) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    }

    // 2. Mobile Menu Toggle
    const navToggle = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');
    
    if (navToggle && navMenu) {
        navToggle.addEventListener('click', () => {
            navMenu.classList.toggle('active');
            
            // Toggle hamburger icon animation
            const icon = navToggle.querySelector('i');
            if (navMenu.classList.contains('active')) {
                icon.className = 'fa-solid fa-xmark';
            } else {
                icon.className = 'fa-solid fa-bars-staggered';
            }
        });
    }

    // Close mobile menu when clicking nav links
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (navMenu && navMenu.classList.contains('active')) {
                navMenu.classList.remove('active');
                if (navToggle) {
                    const icon = navToggle.querySelector('i');
                    icon.className = 'fa-solid fa-bars-staggered';
                }
            }
        });
    });

    // 3. Scroll-based Intersection Observer Animations
    const animatedElements = document.querySelectorAll('.scroll-animate');
    
    if ('IntersectionObserver' in window && animatedElements.length > 0) {
        const animationObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animated');
                    observer.unobserve(entry.target); // Trigger only once
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });
        
        animatedElements.forEach(element => {
            animationObserver.observe(element);
        });
    } else {
        // Fallback for older browsers
        animatedElements.forEach(element => {
            element.classList.add('animated');
        });
    }

    // 4. Contact Form Frontend Validation
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', (e) => {
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const subject = document.getElementById('subject').value.trim();
            const message = document.getElementById('message').value.trim();
            
            let errors = [];
            
            if (name.length < 2) {
                errors.push('Name must be at least 2 characters long.');
            }
            
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(email)) {
                errors.push('Please enter a valid email address.');
            }
            
            if (subject.length < 3) {
                errors.push('Subject must be at least 3 characters long.');
            }
            
            if (message.length < 10) {
                errors.push('Message must be at least 10 characters long.');
            }
            
            if (errors.length > 0) {
                e.preventDefault(); // Stop form submission
                
                // Show errors in an alert box
                let alertBox = document.getElementById('formAlert');
                if (!alertBox) {
                    alertBox = document.createElement('div');
                    alertBox.id = 'formAlert';
                    alertBox.className = 'alert alert-error';
                    contactForm.insertBefore(alertBox, contactForm.firstChild);
                } else {
                    alertBox.className = 'alert alert-error';
                }
                
                alertBox.innerHTML = `<i class="fa-solid fa-circle-exclamation"></i> <div>${errors.join('<br>')}</div>`;
                alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
    }
});
