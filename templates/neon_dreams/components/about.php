<?php
/**
 * About Component - Neon Dreams Template
 */
$about_content = htmlspecialchars($data['about_content'] ?? $data['about_text'] ?? 'I am a passionate digital creator specializing in building immersive web experiences. With expertise in modern design and development, I transform ideas into reality.');
$about_image = $data['about_image'] ?? 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=800&q=80';
$skills = $data['skills'] ?? [];
?>
<section class="about section" id="about">
    <div class="about-container">
        <div class="about-image">
            <img src="<?= $about_image ?>" alt="About">
        </div>
        <div class="about-content">
            <span class="section-label">About Me</span>
            <h2>Building the Future</h2>
            <p><?= $about_content ?></p>
            <?php if (!empty($skills)): ?>
            <div class="project-tech" style="margin-top: 1.5rem;">
                <?php foreach ($skills as $skill): ?>
                <span class="tech-tag"><?= htmlspecialchars($skill['name'] ?? $skill) ?></span>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>
