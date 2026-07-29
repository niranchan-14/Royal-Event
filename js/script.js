/* Royal Event JavaScript - Interactive Functions & UI Logic */

document.addEventListener('DOMContentLoaded', () => {
    initStickyNavbar();
    initScrollToTop();
    initStatsCounter();
    initThemeToggle();
    initEventFilters();
    initFormValidations();
    initPhotoPreviews();
});

/* 1. Sticky Navbar */
function initStickyNavbar() {
    const navbar = document.querySelector('.navbar-royal');
    if (!navbar) return;
    
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            navbar.style.padding = '10px 0';
            navbar.style.boxShadow = '0 10px 30px rgba(0,0,0,0.6)';
        } else {
            navbar.style.padding = '18px 0';
            navbar.style.boxShadow = 'none';
        }
    });
}

/* 2. Scroll to Top */
function initScrollToTop() {
    const btn = document.getElementById('scrollTopBtn');
    if (!btn) return;

    window.addEventListener('scroll', () => {
        if (window.scrollY > 300) {
            btn.classList.add('active');
        } else {
            btn.classList.remove('active');
        }
    });

    btn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

/* 3. Animated Stats Counter */
function initStatsCounter() {
    const counters = document.querySelectorAll('.stat-number[data-target]');
    if (!counters.length) return;

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const counter = entry.target;
                const target = parseInt(counter.getAttribute('data-target'));
                const duration = 2000;
                const stepTime = 20;
                const steps = duration / stepTime;
                const increment = target / steps;
                let current = 0;

                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        counter.innerText = target.toLocaleString() + '+';
                        clearInterval(timer);
                    } else {
                        counter.innerText = Math.floor(current).toLocaleString();
                    }
                }, stepTime);

                observer.unobserve(counter);
            }
        });
    }, { threshold: 0.5 });

    counters.forEach(counter => observer.observe(counter));
}

/* 4. Theme Switcher (Dark/Light) */
function initThemeToggle() {
    const themeBtn = document.getElementById('themeToggleBtn');
    if (!themeBtn) return;

    const currentTheme = localStorage.getItem('royalTheme') || 'dark';
    if (currentTheme === 'light') {
        document.body.classList.add('light-theme');
        themeBtn.innerHTML = '<i class="fas fa-moon"></i>';
    }

    themeBtn.addEventListener('click', () => {
        document.body.classList.toggle('light-theme');
        const isLight = document.body.classList.contains('light-theme');
        localStorage.setItem('royalTheme', isLight ? 'light' : 'dark');
        themeBtn.innerHTML = isLight ? '<i class="fas fa-moon"></i>' : '<i class="fas fa-sun"></i>';
    });
}

/* 5. Event Filter Pills & Search */
function initEventFilters() {
    const filterBtns = document.querySelectorAll('.event-filter-btn');
    const searchInput = document.getElementById('eventSearchInput');
    const eventCards = document.querySelectorAll('.event-item-col');

    if (!eventCards.length) return;

    function filterEvents() {
        const activeCategory = document.querySelector('.event-filter-btn.active')?.dataset.category || 'all';
        const query = searchInput ? searchInput.value.toLowerCase().trim() : '';

        eventCards.forEach(card => {
            const category = card.dataset.category || '';
            const title = card.dataset.title ? card.dataset.title.toLowerCase() : '';
            const venue = card.dataset.venue ? card.dataset.venue.toLowerCase() : '';

            const matchesCategory = (activeCategory === 'all' || category === activeCategory);
            const matchesSearch = (!query || title.includes(query) || venue.includes(query));

            if (matchesCategory && matchesSearch) {
                card.style.display = 'block';
                card.classList.add('animate__animated', 'animate__fadeIn');
            } else {
                card.style.display = 'none';
            }
        });
    }

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => b.classList.remove('active', 'btn-gold'));
            filterBtns.forEach(b => b.classList.add('btn-outline-gold'));
            
            btn.classList.remove('btn-outline-gold');
            btn.classList.add('active', 'btn-gold');
            filterEvents();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('keyup', filterEvents);
    }
}

/* 6. Form Client-Side Validations */
function initFormValidations() {
    const regForm = document.getElementById('royalRegistrationForm');
    if (!regForm) return;

    regForm.addEventListener('submit', (e) => {
        const email = document.getElementById('email');
        const phone = document.getElementById('phone');
        const terms = document.getElementById('terms');
        let valid = true;

        // Email validation
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (email && !emailRegex.test(email.value.trim())) {
            showFieldError(email, 'Please enter a valid email address.');
            valid = false;
        } else if (email) {
            clearFieldError(email);
        }

        // Phone validation
        const phoneRegex = /^[\+\d\s\-\(\)]{7,20}$/;
        if (phone && !phoneRegex.test(phone.value.trim())) {
            showFieldError(phone, 'Please enter a valid phone number (min 7 digits).');
            valid = false;
        } else if (phone) {
            clearFieldError(phone);
        }

        // Terms validation
        if (terms && !terms.checked) {
            alert('You must agree to the Terms and Conditions to proceed.');
            valid = false;
        }

        if (!valid) {
            e.preventDefault();
        }
    });
}

function showFieldError(field, msg) {
    field.classList.add('is-invalid');
    let parent = field.parentElement;
    let feedback = parent.querySelector('.invalid-feedback');
    if (!feedback) {
        feedback = document.createElement('div');
        feedback.className = 'invalid-feedback';
        parent.appendChild(feedback);
    }
    feedback.innerText = msg;
}

function clearFieldError(field) {
    field.classList.remove('is-invalid');
    field.classList.add('is-valid');
}

/* 7. Image Upload Preview */
function initPhotoPreviews() {
    const photoInput = document.getElementById('photo');
    const photoPreview = document.getElementById('photoPreview');
    
    if (photoInput && photoPreview) {
        photoInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    photoPreview.src = e.target.result;
                    photoPreview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        });
    }
}
