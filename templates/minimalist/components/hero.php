<?php
/**
 * Hero Component - Minimalist Template
 */
?>
<section class="hero" style="background-image: url('<?= htmlspecialchars($data['hero_background']) ?>');">
    <div class="hero-content">
        <h1><?= htmlspecialchars($data['hero_headline']) ?></h1>
        <p class="subtitle"><?= htmlspecialchars($data['hero_subheadline']) ?></p>
        <div class="skills">
            <?php foreach ($data['skills'] as $skill): ?>
            <span class="skill-tag"><?= htmlspecialchars($skill['name']) ?></span>
            <?php endforeach; ?>
        </div>
        <div style="margin-top: 3rem; display: flex; gap: 1.5rem;">
            <a href="#work" class="btn-primary"><?= htmlspecialchars($data['hero_cta']) ?></a>
            <a href="#contact" class="btn-secondary"><?= htmlspecialchars($data['hero_cta_secondary']) ?></a>
        </div>
    </div>
</section>
