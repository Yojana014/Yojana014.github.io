<!-- components/experience.php -->
<section id="experience" class="section experience-section">
    <div class="container">
        <div class="fade-up">
            <h2 class="section-heading">Journey</h2>
            <p class="section-subtitle">A timeline of my professional growth and key milestones.</p>
        </div>

        <div class="timeline">
            <?php
            $experiences = [
                [
                    "role" => "Senior Full-Stack Engineer",
                    "company" => "Tech Innovators Inc.",
                    "period" => "2023 - Present",
                    "description" => "Leading a team of 5 developers to rebuild the core SaaS platform. Improved performance by 60% and introduced a scalable micro-frontend architecture."
                ],
                [
                    "role" => "Frontend Developer",
                    "company" => "Creative Web Agency",
                    "period" => "2020 - 2023",
                    "description" => "Developed award-winning Awwwards recognized websites. Mastered advanced GSAP animations and WebGL integrations."
                ],
                [
                    "role" => "Web Developer",
                    "company" => "Startup Hub",
                    "period" => "2018 - 2020",
                    "description" => "Built MVPs for early-stage startups using rapid prototyping, React, and Firebase."
                ]
            ];

            foreach ($experiences as $index => $exp): ?>
                <div class="timeline-item fade-up">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content glass-panel hoverable">
                        <div class="timeline-header">
                            <h3><?php echo $exp['role']; ?></h3>
                            <span class="timeline-period"><?php echo $exp['period']; ?></span>
                        </div>
                        <h4 class="timeline-company"><?php echo $exp['company']; ?></h4>
                        <p><?php echo $exp['description']; ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<style>
.experience-section {
    background: var(--background);
}

.timeline {
    position: relative;
    max-width: 800px;
    margin: 0 auto;
}

.timeline::before {
    content: '';
    position: absolute;
    top: 0;
    left: 24px;
    height: 100%;
    width: 2px;
    background: var(--glass-border);
}

.timeline-item {
    position: relative;
    padding-left: 5rem;
    margin-bottom: 3rem;
}

.timeline-item:last-child {
    margin-bottom: 0;
}

.timeline-dot {
    position: absolute;
    top: 1.5rem;
    left: 17px;
    width: 16px;
    height: 16px;
    background: var(--accent);
    border-radius: 50%;
    box-shadow: 0 0 10px var(--accent-glow);
    z-index: 1;
}

.timeline-content {
    padding: 2rem;
    transition: transform 0.3s ease;
}

.timeline-content:hover {
    transform: translateX(10px);
}

.timeline-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.5rem;
    flex-wrap: wrap;
    gap: 1rem;
}

.timeline-header h3 {
    font-size: 1.5rem;
    margin: 0;
}

.timeline-period {
    color: var(--accent);
    font-size: 0.875rem;
    font-weight: 500;
    background: rgba(59, 130, 246, 0.1);
    padding: 0.25rem 0.75rem;
    border-radius: 100px;
}

.timeline-company {
    font-size: 1.125rem;
    color: var(--text-strong);
    margin-bottom: 1rem;
    font-weight: 500;
}

.timeline-content p {
    color: var(--text-light);
    line-height: 1.6;
    margin: 0;
}

@media (max-width: 768px) {
    .timeline::before {
        left: 14px;
    }
    .timeline-item {
        padding-left: 3rem;
    }
    .timeline-dot {
        left: 7px;
    }
    .timeline-content {
        padding: 1.5rem;
    }
}
</style>

