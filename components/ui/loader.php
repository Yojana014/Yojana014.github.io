<!-- components/ui/loader.php -->
<div id="loading-screen" class="loader-container">
    <div class="loader-content">
        <div id="loader-counter" class="counter">0%</div>
        <div class="progress-bar">
            <div id="loader-fill" class="progress-fill"></div>
        </div>
        <div class="loading-text">Initializing Experience...</div>
    </div>
</div>

<style>
.loader-container {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background-color: var(--background);
    z-index: var(--z-loader);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--foreground);
}

.loader-content {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 2rem;
    width: 80%;
    max-width: 400px;
}

.counter {
    font-size: 4rem;
    font-weight: 700;
    font-family: var(--font-inter);
    letter-spacing: -0.05em;
    background: linear-gradient(180deg, var(--foreground), var(--text-medium));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.progress-bar {
    width: 100%;
    height: 2px;
    background: var(--glass-border);
    position: relative;
    overflow: hidden;
    border-radius: 2px;
}

.progress-fill {
    position: absolute;
    top: 0;
    left: 0;
    height: 100%;
    width: 0%;
    background-color: var(--foreground);
}

.loading-text {
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.2em;
    opacity: 0.5;
}
</style>

