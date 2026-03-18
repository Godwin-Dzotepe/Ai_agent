<?php
/**
 * Header Component - Warm Sunset Template
 */
$brandName = htmlspecialchars($data['portfolio_name'] ?? $data['name'] ?? 'Portfolio');
?>
<nav class="nav">
    <div class="nav-container">
        <a href="#" class="nav-logo"><?= $brandName ?></a>
        <div class="nav-menu">
            <a href="#hero">Home</a>
            <a href="#projects">Work</a>
            <a href="#services">Services</a>
            <a href="#about">About</a>
            <a href="#contact">Contact</a>
        </div>
        <a href="#contact" class="nav-cta">Let's Talk</a>
    </div>
</nav>
