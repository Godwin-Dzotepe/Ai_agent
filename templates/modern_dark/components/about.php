<?php
/**
 * About Component - Modern Dark Template
 */
?>
<section id="about" class="section">
    <div class="hero-content" style="grid-template-columns: 1fr 1.2fr;">
        <div class="hero-image">
            <img src="<?= htmlspecialchars($data['about_image']) ?>" alt="Working" style="height: 500px;">
        </div>
        <div>
            <h2 class="section-title" style="margin-bottom: 2rem;"><?= htmlspecialchars($data['about_title'] ?? 'About') ?> <span>Me</span></h2>
            <p style="font-size: 1.2rem; color: #cbd5e1; margin-bottom: 2rem;"><?= htmlspecialchars($data['about_content']) ?></p>
            <div class="skills-grid">
                <?php foreach ($data['skills'] as $skill): ?>
                <span class="skill-tag"><?= htmlspecialchars($skill['name']) ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
