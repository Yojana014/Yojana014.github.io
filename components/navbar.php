<!-- components/navbar.php -->
<nav class="navbar">
    <div class="container navbar-container">
        <a href="#hero" class="navbar-brand text-gradient">Yojana.</a>
        
        <div class="navbar-menu-wrapper">
            <div class="navbar-links">
                <a href="#about" class="nav-link hoverable">About</a>
                <a href="#skills" class="nav-link hoverable">Skills</a>
                <a href="#projects" class="nav-link hoverable">Work</a>
                <a href="#experience" class="nav-link hoverable">Experience</a>
                <a href="#contact" class="nav-link hoverable">Contact</a>
            </div>
            
            <button id="theme-toggle" class="theme-toggle hoverable" aria-label="Toggle Theme">
                <i data-lucide="sun" class="sun-icon"></i>
                <i data-lucide="moon" class="moon-icon" style="display: none;"></i>
            </button>
        </div>

        <button class="mobile-menu-btn" aria-label="Toggle Menu">
            <i data-lucide="menu" class="menu-icon"></i>
            <i data-lucide="x" class="close-icon" style="display: none;"></i>
        </button>
    </div>
</nav>

<style>
.navbar {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    z-index: var(--z-nav);
    background: var(--glass-bg);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border-bottom: 1px solid var(--glass-border);
    transition: all 0.3s ease;
}

.navbar-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    height: 80px;
}

.navbar-brand {
    font-size: 1.5rem;
    font-weight: 700;
    letter-spacing: -0.05em;
}

.navbar-menu-wrapper {
    display: flex;
    align-items: center;
    gap: 2rem;
}

.navbar-links {
    display: flex;
    gap: 2rem;
    align-items: center;
}

.nav-link {
    font-size: 0.95rem;
    font-weight: 500;
    color: var(--text-muted);
    transition: color 0.3s ease;
}

.nav-link:hover {
    color: var(--foreground);
}

.theme-toggle {
    position: static; 
    width: 40px;
    height: 40px;
}

.mobile-menu-btn {
    display: none;
    width: 40px;
    height: 40px;
    align-items: center;
    justify-content: center;
    color: var(--foreground);
    z-index: 1001; 
}

@media (max-width: 768px) {
    .mobile-menu-btn {
        display: flex;
    }
    
    .navbar-menu-wrapper {
        position: fixed;
        top: 0;
        right: -100%;
        width: 80%;
        height: 100vh;
        background: var(--background);
        border-left: 1px solid var(--glass-border);
        flex-direction: column;
        justify-content: center;
        align-items: center;
        transition: right 0.3s ease;
        z-index: 1000;
        padding: 2rem;
        box-shadow: -10px 0 30px var(--bg-overlay);
    }

    .navbar-menu-wrapper.active {
        right: 0;
    }

    .navbar-links {
        flex-direction: column;
        gap: 2rem;
        text-align: center;
        width: 100%;
    }

    .nav-link {
        font-size: 1.25rem;
        display: block;
        padding: 1rem;
    }

    .theme-toggle {
        margin-top: 2rem;
    }
}
</style>
