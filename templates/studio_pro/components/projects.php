<?php
/**
 * Projects Component
 */
?>
<section id="work" class="section">
    <h2 class="section-title"><?= htmlspecialchars($data['projects_title'] ?? 'Featured Projects') ?></h2>
    <div class="projects-grid">
        <?php foreach ($data['projects'] as $project): ?>
        <div class="project-card">
            <img src="<?= htmlspecialchars($project['image']) ?>" alt="<?= htmlspecialchars($project['title']) ?>">
            <div class="project-info">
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
        </div>
        <?php endforeach; ?>
    </div>
</section>