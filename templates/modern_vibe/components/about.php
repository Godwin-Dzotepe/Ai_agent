<section id="about" class="vibe-about" style="background-color: #f9fafb;">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: center;">
        <div class="vibe-about-img" style="border-radius: 24px; overflow: hidden; box-shadow: 0 20px 50px rgba(0,0,0,0.1);">
            <img src="<?= htmlspecialchars($data['about_image']) ?>" alt="About" style="width: 100%; height: auto; display: block;">
        </div>
        <div class="vibe-about-content">
            <h2 style="font-size: 2.5rem; margin-bottom: 24px;">About Me</h2>
            <p style="font-size: 1.1rem; color: #4b5563; margin-bottom: 30px;"><?= nl2br(htmlspecialchars($data['about_content'])) ?></p>
            <div style="display: flex; flex-wrap: wrap; gap: 12px; margin-top: 40px;">
                <?php foreach ($data['skills'] as $skill): ?>
                <div style="padding: 10px 20px; background: white; border: 1px solid #e5e7eb; border-radius: 12px; font-weight: 500; color: #1f2937;">
                    <?= htmlspecialchars($skill['name']) ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
