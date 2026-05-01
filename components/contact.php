<!-- components/contact.php -->
<section id="contact" class="section contact-section">
    <div class="container">
        <div class="contact-grid fade-up">
            <div class="contact-info">
                <h2 class="section-heading">Let's build something <br/><span class="text-gradient">extraordinary.</span></h2>
                <p class="contact-desc">
                    Whether you have a specific project in mind, or just want to explore possibilities, 
                    I'm currently open to new opportunities and collaborations.
                </p>
                
                <div class="social-links">
                    <a href="#" class="social-link hoverable">
                        <i data-lucide="github"></i>
                    </a>
                    <a href="#" class="social-link hoverable">
                        <i data-lucide="linkedin"></i>
                    </a>
                    <a href="#" class="social-link hoverable">
                        <i data-lucide="twitter"></i>
                    </a>
                    <a href="#" class="social-link hoverable">
                        <i data-lucide="mail"></i>
                    </a>
                </div>
            </div>

            <div class="contact-form-container glass-panel hoverable">
                <form class="contact-form" onsubmit="event.preventDefault(); alert('Form submitted!');">
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" id="name" required class="hoverable">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" required class="hoverable">
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" rows="5" required class="hoverable"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary hoverable" style="width: 100%;">
                        Send Message <i data-lucide="send" style="width: 16px; height: 16px;"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <footer class="footer">
        <div class="container">
            <p>&copy; <?php echo date("Y"); ?> Portfolio. Designed & Built with precision.</p>
        </div>
    </footer>
</section>

<style>
.contact-section {
    position: relative;
    padding-bottom: 0; /* Let footer handle bottom padding */
}

.contact-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4rem;
    align-items: center;
    margin-bottom: 6rem;
}

.contact-desc {
    color: var(--text-muted);
    font-size: 1.125rem;
    line-height: 1.6;
    margin-bottom: 3rem;
}

.social-links {
    display: flex;
    gap: 1rem;
}

.social-link {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    border: 1px solid var(--glass-border);
    background: var(--glass-bg);
    color: var(--foreground);
    transition: all 0.3s ease;
}

.social-link:hover {
    background: var(--foreground);
    color: var(--background);
    transform: translateY(-5px);
}

.contact-form-container {
    padding: 3rem;
}

.contact-form {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.form-group label {
    font-size: 0.875rem;
    font-weight: 500;
    color: var(--text-strong);
}

.form-group input,
.form-group textarea {
    background: var(--bg-hover);
    border: 1px solid var(--glass-border);
    border-radius: 8px;
    padding: 1rem;
    color: var(--foreground);
    font-family: var(--font-inter);
    transition: border-color 0.3s ease, background 0.3s ease;
}

.form-group input:focus,
.form-group textarea:focus {
    outline: none;
    border-color: var(--accent);
    background: var(--bg-active);
}

.footer {
    border-top: 1px solid var(--glass-border);
    padding: 2rem 0;
    text-align: center;
    color: var(--text-medium);
    font-size: 0.875rem;
}

@media (max-width: 992px) {
    .contact-grid {
        grid-template-columns: 1fr;
    }
    .contact-form-container {
        padding: 2rem;
    }
}
</style>

