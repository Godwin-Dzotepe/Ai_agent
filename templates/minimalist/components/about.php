<?php
/**
 * About Component - Minimalist Template
 */
?>
<section id="about" class="section">
    <p class="section-title"><?= htmlspecialchars($data['about_title'] ?? 'About Me') ?></p>
    <div class="about-section">
        <div style="position: relative;">
            <img src="<?= htmlspecialchars($data['profile_image']) ?>" alt="<?= htmlspecialchars($data['name']) ?>" style="width: 100%; border-radius: 32px; box-shadow: 0 20px 40px rgba(0,0,0,0.1);">
        </div>
        <div>
            <h3 style="font-size: 2.5rem; font-weight: 800; margin-bottom: 1.5rem;"><?= htmlspecialchars($data['about_title'] ?? 'About Me') ?></h3>
            <p class="about-text"><?= htmlspecialchars($data['about_content']) ?></p>
            <div style="margin-top: 2rem; display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                <div>
                    <h4 style="font-size: 2rem; font-weight: 800; color: var(--primary);">10+</h4>
                    <p style="color: #666; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.1em;">Years Experience</p>
                </div>
                <div>
                    <h4 style="font-size: 2rem; font-weight: 800; color: var(--primary);">50+</h4>
                    <p style="color: #666; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.1em;">Projects Completed</p>
                </div>
            </div>
        </div>
    </div>
</section>
