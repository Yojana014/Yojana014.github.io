// Wait for DOM to load
document.addEventListener("DOMContentLoaded", () => {
    // Disable right click
    document.addEventListener('contextmenu', event => event.preventDefault());

    // Initialize Lucide Icons
    lucide.createIcons();

    // Register GSAP ScrollTrigger
    gsap.registerPlugin(ScrollTrigger);

    initThemeToggle();
    initLoader();
    initMobileMenu();
});

function initThemeToggle() {
    const toggleBtn = document.getElementById('theme-toggle');
    const sunIcon = toggleBtn.querySelector('.sun-icon');
    const moonIcon = toggleBtn.querySelector('.moon-icon');
    
    // Check local storage or system preference
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme === 'light') {
        document.documentElement.setAttribute('data-theme', 'light');
        sunIcon.style.display = 'none';
        moonIcon.style.display = 'block';
    }

    toggleBtn.addEventListener('click', () => {
        const currentTheme = document.documentElement.getAttribute('data-theme');
        let newTheme = 'dark';
        
        if (currentTheme !== 'light') {
            newTheme = 'light';
            sunIcon.style.display = 'none';
            moonIcon.style.display = 'block';
        } else {
            sunIcon.style.display = 'block';
            moonIcon.style.display = 'none';
        }
        
        document.documentElement.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme);
        
        // Re-calculate ScrollTriggers when theme changes as layout might shift slightly
        ScrollTrigger.refresh();
    });
}

function initMobileMenu() {
    const menuBtn = document.querySelector('.mobile-menu-btn');
    const menuWrapper = document.querySelector('.navbar-menu-wrapper');
    const menuIcon = document.querySelector('.menu-icon');
    const closeIcon = document.querySelector('.close-icon');
    const navLinks = document.querySelectorAll('.nav-link');

    if (!menuBtn) return;

    function toggleMenu() {
        menuWrapper.classList.toggle('active');
        const isOpen = menuWrapper.classList.contains('active');
        
        if (isOpen) {
            menuIcon.style.display = 'none';
            closeIcon.style.display = 'block';
            document.body.style.overflow = 'hidden'; 
        } else {
            menuIcon.style.display = 'block';
            closeIcon.style.display = 'none';
            document.body.style.overflow = '';
        }
    }

    menuBtn.addEventListener('click', toggleMenu);

    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (menuWrapper.classList.contains('active')) {
                toggleMenu();
            }
        });
    });
}

function initLoader() {
    let progress = 0;
    const counter = document.getElementById("loader-counter");
    const fill = document.getElementById("loader-fill");
    const loaderScreen = document.getElementById("loading-screen");

    const interval = setInterval(() => {
        progress += Math.floor(Math.random() * 10) + 1;
        if (progress > 100) progress = 100;

        counter.innerText = progress + "%";
        fill.style.width = progress + "%";

        if (progress === 100) {
            clearInterval(interval);
            
            // GSAP Animation to remove loader
            gsap.to(loaderScreen, {
                yPercent: -100,
                opacity: 0,
                duration: 1,
                ease: "power4.inOut",
                delay: 0.5,
                onComplete: () => {
                    loaderScreen.style.display = "none";
                    initHeroAnimations();
                    initScrollAnimations();
                }
            });
        }
    }, 40);
}

function initHeroAnimations() {
    // Only elements present in the hero component will be animated
    const tl = gsap.timeline();

    tl.fromTo(".hero-badge", 
        { opacity: 0, y: 20 }, 
        { opacity: 1, y: 0, duration: 0.8, ease: "power3.out" }
    )
    .fromTo(".hero-intro", 
        { opacity: 0, y: 20 }, 
        { opacity: 1, y: 0, duration: 0.8, ease: "power3.out" },
        "-=0.6"
    )
    .fromTo(".hero-title .line", 
        { opacity: 0, y: 40 }, 
        { opacity: 1, y: 0, duration: 0.8, stagger: 0.1, ease: "power3.out" },
        "-=0.4"
    )
    .fromTo(".hero-subtitle", 
        { opacity: 0, y: 20 }, 
        { opacity: 1, y: 0, duration: 0.8, ease: "power3.out" },
        "-=0.6"
    )
    .fromTo(".hero-actions", 
        { opacity: 0, y: 20 }, 
        { opacity: 1, y: 0, duration: 0.8, ease: "power3.out" },
        "-=0.6"
    );
}

// Will be called when new components are added that need scroll animations
function initScrollAnimations() {
    const fadeUpElements = document.querySelectorAll('.fade-up');
    fadeUpElements.forEach((el) => {
        gsap.fromTo(el,
            { opacity: 0, y: 50 },
            {
                opacity: 1,
                y: 0,
                duration: 0.8,
                ease: "power3.out",
                scrollTrigger: {
                    trigger: el,
                    start: "top 80%",
                    toggleActions: "play none none reverse"
                }
            }
        );
    });
}

