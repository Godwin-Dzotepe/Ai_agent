<?php
/**
 * Hero Component - Neon Dreams Template
 */
$headline = htmlspecialchars($data['hero_headline'] ?? $data['headline'] ?? 'Digital Creator');
$subheadline = htmlspecialchars($data['hero_subheadline'] ?? $data['subtitle'] ?? 'Crafting immersive digital experiences with cutting-edge design.');
$cta_primary = htmlspecialchars($data['hero_cta'] ?? 'View Work');
$cta_secondary = htmlspecialchars($data['hero_cta_secondary'] ?? 'Get in Touch');
$profileImage = $data['profile_image'] ?? 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=600&q=80';
?>
<section class="hero" id="hero">
    <div class="hero-bg"></div>
    <div class="hero-container">
        <div class="hero-content">
            <span class="hero-badge">Portfolio</span>
            <h1><?= $headline ?></h1>
            <p><?= $subheadline ?></p>
            <div class="hero-buttons">
                <a href="#projects" class="btn-primary"><?= $cta_primary ?></a>
                <a href="#contact" class="btn-secondary"><?= $cta_secondary ?></a>
            </div>
        </div>
        <div class="hero-image">
            <div class="hero-glow"></div>
            <img src="<?= $profileImage ?>" alt="Profile">
        </div>
    </div>
</section>
