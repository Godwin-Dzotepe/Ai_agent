<?php
/**
 * Hero Component - Minimal Light Template
 */
$headline = htmlspecialchars($data['hero_headline'] ?? $data['headline'] ?? 'Creative Designer');
$subheadline = htmlspecialchars($data['hero_subheadline'] ?? $data['subtitle'] ?? 'Creating beautiful digital experiences');
$cta_primary = htmlspecialchars($data['hero_cta'] ?? 'View Work');
$cta_secondary = htmlspecialchars($data['hero_cta_secondary'] ?? 'Get in Touch');
$profileImage = $data['profile_image'] ?? 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=600&q=80';
?>
<section class="hero" id="hero">
    <div class="hero-container">
        <div class="hero-content">
            <span class="hero-label">Portfolio</span>
            <h1><?= $headline ?></h1>
            <p><?= $subheadline ?></p>
            <div class="hero-buttons">
                <a href="#projects" class="btn-primary"><?= $cta_primary ?></a>
                <a href="#contact" class="btn-secondary"><?= $cta_secondary ?></a>
            </div>
        </div>
        <div class="hero-image">
            <img src="<?= $profileImage ?>" alt="Profile">
        </div>
    </div>
</section>
