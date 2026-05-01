<!-- components/about.php -->
<section id="about" class="section about-section">
    <div class="container">
        <div class="about-grid">
            <div class="about-content fade-up">
                <h2 class="about-heading">
                    Beyond <span class="text-gradient">syntax</span>.
                </h2>
                <p class="about-paragraph">
                    My journey isn't just about writing codeâ€”it's about understanding 
                    the intersection of human psychology and digital interfaces. I believe 
                    that the best applications feel invisible to the user.
                </p>
                <p class="about-paragraph">
                    With a background spanning front-end architecture to back-end scalability, 
                    I bring a holistic approach to product development. I don't just execute; 
                    I partner with teams to shape the vision and deliver pixel-perfect reality.
                </p>
            </div>

            <div class="about-cards">
                <div class="glass-panel about-card fade-up hoverable">
                    <div class="icon-wrapper">
                        <i data-lucide="code-2"></i>
                    </div>
                    <h3>Clean Architecture</h3>
                    <p>Scalable, maintainable, and self-documenting codebases.</p>
                </div>
                
                <div class="glass-panel about-card fade-up hoverable" style="transition-delay: 0.1s;">
                    <div class="icon-wrapper">
                        <i data-lucide="zap"></i>
                    </div>
                    <h3>Performance First</h3>
                    <p>Optimized assets, minimal bundles, and fluid 60fps animations.</p>
                </div>
                
                <div class="glass-panel about-card fade-up hoverable" style="transition-delay: 0.2s;">
                    <div class="icon-wrapper">
                        <i data-lucide="cpu"></i>
                    </div>
                    <h3>Systems Thinking</h3>
                    <p>Designing components that work together harmoniously.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.about-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4rem;
    align-items: center;
}

.about-heading {
    font-size: clamp(2.5rem, 5vw, 4rem);
    margin-bottom: 2rem;
    line-height: 1.1;
}

.about-paragraph {
    font-size: 1.125rem;
    color: var(--text-muted);
    line-height: 1.7;
    margin-bottom: 1.5rem;
}

.about-cards {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.about-card {
    padding: 2rem;
    display: flex;
    flex-direction: column;
    gap: 1rem;
    transition: transform 0.3s ease, background 0.3s ease;
}

.about-card:hover {
    transform: translateX(10px);
    background: var(--bg-hover);
}

.icon-wrapper {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: rgba(59, 130, 246, 0.1);
    color: var(--accent);
    display: flex;
    align-items: center;
    justify-content: center;
}

.about-card h3 {
    font-size: 1.25rem;
    margin: 0;
}

.about-card p {
    color: var(--text-light);
    margin: 0;
    line-height: 1.5;
}

@media (max-width: 992px) {
    .about-grid {
        grid-template-columns: 1fr;
    }
    
    .about-card:hover {
        transform: translateY(-5px);
    }
}
</style>

