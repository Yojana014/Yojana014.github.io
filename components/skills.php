<!-- components/skills.php -->
<section id="skills" class="section skills-section">
    <div class="container">
        <div class="skills-header fade-up">
            <h2 class="skills-heading">Technical Arsenal</h2>
            <p class="skills-subtitle">
                I leverage the most modern, robust technologies to build scalable solutions.
            </p>
        </div>

        <div class="skills-grid">
            <?php
            $skillCategories = [
                [
                    "title" => "Frontend",
                    "skills" => ["HTML5", "CSS3 / Sass", "JavaScript (ES6+)", "jQuery", "GSAP", "React / Next.js"]
                ],
                [
                    "title" => "Backend & Database",
                    "skills" => ["PHP", "Node.js", "MySQL", "PostgreSQL", "REST APIs", "GraphQL"]
                ],
                [
                    "title" => "Design & Tools",
                    "skills" => ["Figma", "Git / GitHub", "Webpack / Vite", "Docker", "AWS", "CI/CD"]
                ]
            ];

            foreach ($skillCategories as $index => $category): ?>
                <div class="glass-panel category-card fade-up hoverable" style="transition-delay: <?php echo $index * 0.1; ?>s;">
                    <h3><?php echo $category['title']; ?></h3>
                    <div class="tags">
                        <?php foreach ($category['skills'] as $skill): ?>
                            <span class="tag hoverable"><?php echo $skill; ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<style>
.skills-section {
    background: linear-gradient(to bottom, transparent, var(--bg-gradient), transparent);
}

.skills-header {
    text-align: center;
    margin-bottom: 4rem;
}

.skills-heading {
    font-size: clamp(2rem, 4vw, 3rem);
    margin-bottom: 1rem;
}

.skills-subtitle {
    color: var(--text-light);
    max-width: 600px;
    margin: 0 auto;
}

.skills-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
}

.category-card {
    padding: 2.5rem;
    transition: transform 0.3s ease;
}

.category-card:hover {
    transform: translateY(-5px);
}

.category-card h3 {
    font-size: 1.5rem;
    margin-bottom: 2rem;
    border-bottom: 1px solid var(--glass-border);
    padding-bottom: 1rem;
}

.tags {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
}

.tag {
    padding: 0.5rem 1rem;
    background: var(--bg-hover);
    border: 1px solid var(--glass-border);
    border-radius: 100px;
    font-size: 0.875rem;
    transition: all 0.3s ease;
}

.tag:hover {
    background: var(--bg-active);
    transform: scale(1.05);
}
</style>

