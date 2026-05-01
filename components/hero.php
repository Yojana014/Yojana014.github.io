<!-- components/hero.php -->
<section id="hero" class="hero-section">
    <div class="ambient-glow"></div>
    
    <div class="container">
        <div class="hero-grid">
            <div class="hero-content fade-up">
                <div class="hero-badge hoverable">
                    <span class="pulse"></span>
                    Available for new opportunities
                </div>

                <p class="hero-intro fade-up" style="font-size: 1.5rem; margin-bottom: 0.5rem; color: var(--accent); font-weight: 500;">
                    Hi, I am Yojana
                </p>

                <h1 class="hero-title">
                    <div class="line">I architect digital</div>
                    <div class="line text-gradient">experiences.</div>
                </h1>

                <p class="hero-subtitle">
                    Not just writing code. I build world-class, premium web applications 
                    that combine intuitive design with robust engineering.
                </p>

                <div class="hero-actions">
                    <a href="#projects" class="btn btn-primary hoverable">
                        View Work <i data-lucide="arrow-right" style="width: 18px; height: 18px;"></i>
                    </a>
                    <a href="#contact" class="btn btn-secondary hoverable">
                        Contact Me
                    </a>
                </div>
            </div>
            
            <div class="hero-image-container fade-up">
                <div class="image-wrapper glass-panel hoverable">
                    <img src="assets/images/profile.png" alt="Developer Portrait" class="profile-image">
                </div>
            </div>
        </div>
    </div>

    <div class="scroll-indicator fade-up">
        <span class="scroll-text">Scroll</span>
        <div class="scroll-arrow">
            <i data-lucide="chevron-down"></i>
        </div>
    </div>
</section>

<style>
.hero-section {
    position: relative;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    padding-top: 5rem;
}

.ambient-glow {
    position: absolute;
    top: -10%;
    left: 50%;
    transform: translateX(-50%);
    width: 80vw;
    height: 80vw;
    background: radial-gradient(circle, var(--accent-glow) 0%, transparent 60%);
    opacity: 0.15;
    filter: blur(100px);
    z-index: -1;
    pointer-events: none;
}

.hero-grid {
    display: grid;
    grid-template-columns: 1.2fr 1fr;
    gap: 4rem;
    align-items: center;
}

.hero-content {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
}

.hero-image-container {
    position: relative;
    display: flex;
    justify-content: center;
}

.image-wrapper {
    width: 100%;
    max-width: 450px;
    aspect-ratio: 4/5;
    border-radius: 24px;
    overflow: hidden;
    padding: 0.5rem;
    background: var(--glass-bg);
    border: 1px solid var(--glass-border);
    transition: transform 0.5s ease;
}

.image-wrapper:hover {
    transform: translateY(-10px) rotate(2deg);
}

.profile-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 18px;
    filter: grayscale(20%) contrast(1.1);
    transition: filter 0.5s ease;
}

.image-wrapper:hover .profile-image {
    filter: grayscale(0%) contrast(1.2);
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: var(--glass-bg);
    border: 1px solid var(--glass-border);
    border-radius: 100px;
    font-size: 0.875rem;
    margin-bottom: 2rem;
    backdrop-filter: blur(10px);
}

.pulse {
    width: 8px;
    height: 8px;
    background-color: var(--success);
    border-radius: 50%;
    box-shadow: 0 0 10px var(--success);
    animation: pulsing 2s infinite;
}

@keyframes pulsing {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
    70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(16, 185, 129, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
}

.hero-title {
    font-size: clamp(3rem, 8vw, 6rem);
    line-height: 1.1;
    margin-bottom: 1.5rem;
    letter-spacing: -0.04em;
}

.hero-title .line {
    overflow: hidden;
}

.hero-subtitle {
    font-size: clamp(1.125rem, 2vw, 1.5rem);
    color: var(--text-light);
    line-height: 1.6;
    max-width: 600px;
    margin-bottom: 3rem;
}

.hero-actions {
    display: flex;
    gap: 1.5rem;
    align-items: center;
}

.scroll-indicator {
    position: absolute;
    bottom: 2rem;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.5rem;
    color: var(--text-lighter);
}

.scroll-text {
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.2em;
}

.scroll-arrow {
    animation: bounce 2s infinite;
}

@keyframes bounce {
    0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
    40% { transform: translateY(-10px); }
    60% { transform: translateY(-5px); }
}

@media (max-width: 992px) {
    .hero-grid {
        grid-template-columns: 1fr;
        text-align: center;
        gap: 3rem;
    }
    
    .hero-content {
        align-items: center;
    }
    
    .hero-image-container {
        order: -1; /* image on top for mobile */
    }
}

@media (max-width: 768px) {
    .hero-actions {
        flex-direction: column;
        width: 100%;
    }
    .hero-actions .btn {
        width: 100%;
        justify-content: center;
    }
}
</style>

