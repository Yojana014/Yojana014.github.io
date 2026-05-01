<?php
// Main entry point for the portfolio
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio | Premium Web Developer</title>
    <meta name="description" content="World-class, modern, and highly differentiated portfolio website.">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Global CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <!-- GSAP for Animations -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
    <?php include 'components/ui/loader.php'; ?>
    <?php include 'components/navbar.php'; ?>
    
    <main id="smooth-wrapper">
        <div id="smooth-content">
            <?php include 'components/hero.php'; ?>
            <?php include 'components/about.php'; ?>
            <?php include 'components/skills.php'; ?>
            <?php include 'components/projects.php'; ?>
            <?php include 'components/experience.php'; ?>
            <?php include 'components/contact.php'; ?>
        </div>
    </main>

    <!-- Main JavaScript -->
    <script src="assets/js/main.js"></script>
</body>
</html>
