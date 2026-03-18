<?php
/**
 * Skills Component (Standalone)
 */
?>
<section class="section skills">
    <h2 class="section-title"><?= htmlspecialchars($data['skills_title'] ?? 'Skills') ?></h2>
    <div class="skills-grid">
        <?php foreach ($data['skills'] as $skill): ?>
        <span class="skill-tag"><?= htmlspecialchars($skill['name']) ?></span>
        <?php endforeach; ?>
    </div>
</section>