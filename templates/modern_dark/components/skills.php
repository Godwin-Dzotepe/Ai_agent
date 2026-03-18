<?php
/**
 * Skills Component - Modern Dark Template
 * (Standalone skills section - can be used instead of embedding in about)
 */
?>
<section class="skills-section">
    <div style="max-width: 1400px; margin: 0 auto;">
        <h2 class="section-title" style="margin-bottom: 3rem;"><?= htmlspecialchars($data['skills_title'] ?? 'Skills &') ?> <span>Expertise</span></h2>
        <div class="skills-grid">
            <?php foreach ($data['skills'] as $skill): ?>
            <span class="skill-pill"><?= htmlspecialchars($skill['name']) ?></span>
            <?php endforeach; ?>
        </div>
    </div>
</section>
