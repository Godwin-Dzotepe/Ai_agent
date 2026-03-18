<?php
/**
 * Header Component - Minimal Light Template
 */
$logoUrl = $data['logo'] ?? '';
$brandName = htmlspecialchars($data['portfolio_name'] ?? $data['name'] ?? 'Portfolio');
?>
<nav class="nav">
    <div class="nav-container">
        <a href="#" class="nav-logo">
            <?php if (!empty($logoUrl)): ?>
            <img src="<?= htmlspecialchars($logoUrl) ?>" alt="Logo">
            <?php else: ?>
            <?= $brandName ?>
            <?php endif; ?>
        </a>
        <div class="nav-menu">
            <a href="#hero">Home</a>
            <a href="#projects">Work</a>
            <a href="#services">Services</a>
            <a href="#about">About</a>
            <a href="#contact">Contact</a>
        </div>
        <a href="#contact" class="nav-cta">Get in Touch</a>
    </div>
</nav>
