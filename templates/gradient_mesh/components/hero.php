<?php
/**
 * Hero Component
 */
?>
<section class="hero">
    <div class="hero-content">
        <span class="hero-label"><?= htmlspecialchars($data['role']) ?></span>
        <h1><?= htmlspecialchars($data['hero_headline']) ?></h1>
        <p><?= htmlspecialchars($data['about_intro'] ?: $data['hero_subheadline']) ?></p>
        <div class="hero-btns">
            <a href="#work" class="btn-primary"><?= htmlspecialchars($data['hero_cta']) ?></a>
            <a href="#contact" class="btn-secondary"><?= htmlspecialchars($data['hero_cta_secondary']) ?></a>
        </div>
    </div>
    <div class="hero-image">
        <img src="<?= htmlspecialchars($data['profile_image']) ?>" alt="<?= htmlspecialchars($data['name']) ?>">
    </div>
</section>