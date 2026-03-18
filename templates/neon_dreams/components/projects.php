<?php
/**
 * Projects Component - Neon Dreams Template
 */
$projects = $data['projects'] ?? [];
$title = $data['projects_title'] ?? 'Featured Work';
?>
<section class="projects section" id="projects">
    <div class="section-header">
        <span class="section-label">Portfolio</span>
        <h2 class="section-title"><?= $title ?></h2>
    </div>
    <div class="projects-grid">
        <?php if (empty($projects)): ?>
        <div class="project-card">
            <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=800&q=80" alt="Project">
            <div class="project-info">
                <h3>Neon Dashboard</h3>
                <p>A futuristic analytics dashboard with real-time data visualization.</p>
                <div class="project-tech">
                    <span class="tech-tag">React</span>
                    <span class="tech-tag">D3.js</span>
                </div>
            </div>
        </div>
        <div class="project-card">
            <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=800&q=80" alt="Project">
            <div class="project-info">
                <h3>Crypto Exchange</h3>
                <p>Modern cryptocurrency trading platform with advanced features.</p>
                <div class="project-tech">
                    <span class="tech-tag">Vue.js</span>
                    <span class="tech-tag">WebSocket</span>
                </div>
            </div>
        </div>
        <div class="project-card">
            <img src="https://images.unsplash.com/photo-1559028012-481c04fa702d?auto=format&fit=crop&w=800&q=80" alt="Project">
            <div class="project-info">
                <h3>AI Platform</h3>
                <p>Artificial intelligence-powered content generation tool.</p>
                <div class="project-tech">
                    <span class="tech-tag">Python</span>
                    <span class="tech-tag">TensorFlow</span>
                </div>
            </div>
        </div>
        <?php else: ?>
        <?php foreach ($projects as $project): ?>
        <div class="project-card">
            <img src="<?= htmlspecialchars($project['image'] ?? 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=800&q=80') ?>" alt="<?= htmlspecialchars($project['title'] ?? 'Project') ?>">
            <div class="project-info">
                <h3><?= htmlspecialchars($project['title'] ?? 'Project') ?></h3>
                <p><?= htmlspecialchars($project['description'] ?? '') ?></p>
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
        <?php endif; ?>
    </div>
</section>
