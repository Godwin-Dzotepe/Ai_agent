<?php
/**
 * Projects Component - Modern Dark Template
 */
?>
<section id="work" class="section">
    <div class="section-header">
        <h2 class="section-title"><?= htmlspecialchars($data['projects_title'] ?? 'Featured') ?> <span>Work</span></h2>
        <div style="color: #64748b; font-weight: 600;">Selected projects from <?= date('Y') - 2 ?>-<?= date('Y') ?></div>
    </div>
    <div class="projects-grid">
        <?php foreach ($data['projects'] as $project): ?>
        <div class="project-card">
            <img src="<?= htmlspecialchars($project['image']) ?>" alt="<?= htmlspecialchars($project['title']) ?>">
            <div class="project-info">
                <h3><?= htmlspecialchars($project['title']) ?></h3>
                <p><?= htmlspecialchars($project['description']) ?></p>
                <?php if (!empty($project['technologies'])): ?>
                <div class="project-tags">
                    <?php foreach ($project['technologies'] as $tech): ?>
                    <span class="project-tag"><?= htmlspecialchars($tech) ?></span>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>
