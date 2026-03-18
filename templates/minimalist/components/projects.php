<?php
/**
 * Projects Component - Minimalist Template
 */
?>
<section id="work" class="section">
    <p class="section-title">Selected Projects</p>
    <div class="projects-grid">
        <?php foreach ($data['projects'] as $project): ?>
        <div class="project-card">
            <img src="<?= htmlspecialchars($project['image']) ?>" alt="<?= htmlspecialchars($project['title']) ?>">
            <h3><?= htmlspecialchars($project['title']) ?></h3>
            <p><?= htmlspecialchars($project['description']) ?></p>
            <?php if (!empty($project['technologies'])): ?>
            <div class="project-tech">
                <?php foreach ($project['technologies'] as $tech): ?>
                <span class="tech-tag"><?= htmlspecialchars($tech) ?></span>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
</section>
