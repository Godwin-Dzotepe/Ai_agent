<?php
/**
 * Projects Component - Minimal Light Template
 */
$projects = $data['projects'] ?? [];
$title = $data['projects_title'] ?? 'Featured Projects';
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
                <h3>Project One</h3>
                <p>A beautiful portfolio website with modern design.</p>
                <div class="project-tech">
                    <span class="tech-tag">React</span>
                    <span class="tech-tag">Node.js</span>
                </div>
            </div>
        </div>
        <div class="project-card">
            <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=800&q=80" alt="Project">
            <div class="project-info">
                <h3>Project Two</h3>
                <p>E-commerce platform with seamless UX.</p>
                <div class="project-tech">
                    <span class="tech-tag">Vue.js</span>
                    <span class="tech-tag">MongoDB</span>
                </div>
            </div>
        </div>
        <div class="project-card">
            <img src="https://images.unsplash.com/photo-1559028012-481c04fa702d?auto=format&fit=crop&w=800&q=80" alt="Project">
            <div class="project-info">
                <h3>Project Three</h3>
                <p>Mobile-first web application.</p>
                <div class="project-tech">
                    <span class="tech-tag">TypeScript</span>
                    <span class="tech-tag">AWS</span>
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
