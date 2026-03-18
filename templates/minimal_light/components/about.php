<?php
/**
 * About Component - Minimal Light Template
 */
$about_content = htmlspecialchars($data['about_content'] ?? $data['about_text'] ?? 'I am a passionate designer and developer with years of experience creating beautiful digital experiences. I believe in the power of great design to transform businesses and engage users.');
$about_intro = htmlspecialchars($data['about_intro'] ?? '');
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
            <h2>Designing with Purpose</h2>
            <?php if ($about_intro): ?>
            <p><strong><?= $about_intro ?></strong></p>
            <?php endif; ?>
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
