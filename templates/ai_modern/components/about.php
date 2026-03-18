<?php
/**
 * About Component
 */
?>
<section id="about" class="section about">
    <h2 class="section-title"><?= htmlspecialchars($data['about_title'] ?? 'About Me') ?></h2>
    <div class="about-content">
        <div class="about-image">
            <img src="<?= htmlspecialchars($data['profile_image']) ?>" alt="<?= htmlspecialchars($data['name']) ?>">
        </div>
        <div class="about-text">
            <p><?= htmlspecialchars($data['about_content']) ?></p>
            <div class="skills-list">
                <?php foreach ($data['skills'] as $skill): ?>
                <span class="skill-tag"><?= htmlspecialchars($skill['name']) ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>