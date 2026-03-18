<?php
/**
 * Header Component - Minimalist Template
 * Modern navbar with glassmorphism effect
 */
$logoUrl = $data['logo'] ?? '';
$brandName = htmlspecialchars($data['portfolio_name'] ?? $data['name'] ?? 'Portfolio');
?>
<nav class="nav">
    <div class="nav-container">
        <a href="#" class="nav-logo">
            <?php if (!empty($logoUrl)): ?>
            <img src="<?= htmlspecialchars($logoUrl) ?>" alt="Logo" onerror="this.style.display='none'">
            <?php else: ?>
            <div class="logo-icon"><?= strtoupper(substr($brandName, 0, 1)) ?></div>
            <?php endif; ?>
            <span><?= $brandName ?></span>
        </a>
        <div class="nav-links">
            <a href="#hero">Home</a>
            <a href="#work">Work</a>
            <a href="#about">About</a>
            <a href="#services">Services</a>
            <a href="#contact">Contact</a>
        </div>
        <button class="nav-toggle" aria-label="Toggle menu">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
</nav>
