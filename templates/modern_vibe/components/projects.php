<section id="projects" class="vibe-projects">
    <h2 style="text-align: center; font-size: 2.5rem;"><?= htmlspecialchars($data['projects_title']) ?></h2>
    <div class="vibe-projects-grid">
        <?php foreach ($data['projects'] as $project): ?>
        <div class="vibe-project-card">
            <div class="vibe-project-img" style="background-image: url('<?= htmlspecialchars($project['image']) ?>'); background-size: cover; background-position: center;"></div>
            <div class="vibe-project-info">
                <h3 style="font-size: 1.5rem; margin-bottom: 12px;"><?= htmlspecialchars($project['title']) ?></h3>
                <p style="color: #6b7280; font-size: 0.95rem; margin-bottom: 20px;"><?= htmlspecialchars($project['description']) ?></p>
                <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                    <?php foreach ($project['technologies'] as $tech): ?>
                    <span style="font-size: 0.75rem; font-weight: 600; padding: 4px 12px; background: #f3f4f6; color: #4b5563; border-radius: 99px;">
                        <?= htmlspecialchars($tech) ?>
                    </span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>
