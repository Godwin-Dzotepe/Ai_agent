<section class="vibe-hero">
    <h1><?= htmlspecialchars($data['hero_headline']) ?></h1>
    <p><?= htmlspecialchars($data['hero_subheadline']) ?></p>
    <div style="margin-top: 40px; display: flex; gap: 20px; justify-content: center;">
        <a href="#projects" class="vibe-cta"><?= htmlspecialchars($data['hero_cta']) ?></a>
        <a href="#contact" class="vibe-cta" style="background-color: var(--secondary-vibe);"><?= htmlspecialchars($data['hero_cta_secondary']) ?></a>
    </div>
</section>
