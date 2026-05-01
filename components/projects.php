<!-- components/projects.php -->
<section id="projects" class="section projects-section">
    <div class="container">
        <div class="fade-up">
            <h2 class="section-heading">Featured Work</h2>
            <p class="section-subtitle">A selection of premium projects showcasing architecture and impact.</p>
        </div>

        <div class="projects-grid">
            <?php
            $projects = [
                [
                    "title" => "E-Commerce Reimagined",
                    "description" => "A high-performance storefront handling 10k+ concurrent users. Built with custom caching and optimized assets.",
                    "tags" => ["PHP", "JavaScript", "MySQL", "Stripe API"],
                    "image" => "https://images.unsplash.com/photo-1661956602116-aa6865609028?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                ],
                [
                    "title" => "SaaS Dashboard",
                    "description" => "Analytics platform with real-time data visualization. Reduced query latency by 40%.",
                    "tags" => ["HTML/CSS", "jQuery", "Chart.js", "PHP Analytics"],
                    "image" => "https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                ],
                [
                    "title" => "Web3 Platform",
                    "description" => "Decentralized application interface with complex state management and wallet integration.",
                    "tags" => ["Vanilla JS", "GSAP", "Ethers.js"],
                    "image" => "https://images.unsplash.com/photo-1639762681485-074b7f4ec651?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                ]
            ];

            foreach ($projects as $index => $project): ?>
                <div class="project-card fade-up hoverable">
                    <div class="project-image">
                        <img src="<?php echo $project['image']; ?>" alt="<?php echo $project['title']; ?>">
                        <div class="project-overlay">
                            <a href="#" class="btn btn-primary hoverable">View Case Study</a>
                        </div>
                    </div>
                    <div class="project-info">
                        <h3><?php echo $project['title']; ?></h3>
                        <p><?php echo $project['description']; ?></p>
                        <div class="project-tags">
                            <?php foreach ($project['tags'] as $tag): ?>
                                <span><?php echo $tag; ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<style>
.section-heading {
    font-size: clamp(2.5rem, 4vw, 3.5rem);
    margin-bottom: 1rem;
}

.section-subtitle {
    color: var(--text-light);
    font-size: 1.125rem;
    margin-bottom: 4rem;
}

.projects-grid {
    display: flex;
    flex-direction: column;
    gap: 4rem;
}

.project-card {
    display: grid;
    grid-template-columns: 1.2fr 1fr;
    gap: 3rem;
    align-items: center;
    background: var(--glass-bg);
    border: 1px solid var(--glass-border);
    border-radius: 24px;
    padding: 2rem;
    transition: transform 0.3s ease, border-color 0.3s ease;
}

.project-card:hover {
    border-color: var(--bg-border);
}

.project-image {
    position: relative;
    border-radius: 16px;
    overflow: hidden;
    aspect-ratio: 16/9;
}

.project-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.project-card:hover .project-image img {
    transform: scale(1.05);
}

.project-overlay {
    position: absolute;
    inset: 0;
    background: var(--bg-overlay);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.project-card:hover .project-overlay {
    opacity: 1;
}

.project-info {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.project-info h3 {
    font-size: 2rem;
}

.project-info p {
    color: var(--text-muted);
    line-height: 1.6;
    font-size: 1.125rem;
}

.project-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.project-tags span {
    font-size: 0.875rem;
    color: var(--accent);
    background: rgba(59, 130, 246, 0.1);
    padding: 0.25rem 0.75rem;
    border-radius: 100px;
}

/* Alternate rows */
.project-card:nth-child(even) {
    grid-template-columns: 1fr 1.2fr;
}
.project-card:nth-child(even) .project-image {
    order: 2;
}
.project-card:nth-child(even) .project-info {
    order: 1;
}

@media (max-width: 992px) {
    .project-card, .project-card:nth-child(even) {
        grid-template-columns: 1fr;
        padding: 1.5rem;
    }
    .project-card:nth-child(even) .project-image,
    .project-card:nth-child(even) .project-info {
        order: unset;
    }
}
</style>

