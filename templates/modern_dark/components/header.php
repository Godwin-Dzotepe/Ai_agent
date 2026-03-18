<?php
/**
 * Header Component - Modern Dark Template
 */
?>
<nav class="nav">
    <a href="#" style="font-weight: 800; font-size: 1.5rem; letter-spacing: -0.03em;">
        <?= htmlspecialchars($data['name']) ?><span style="color: var(--primary);">.</span>
    </a>
    <div class="nav-links">
        <a href="#work">Work</a>
        <a href="#services">Services</a>
        <a href="#about">About</a>
        <a href="#contact">Contact</a>
    </div>
    <a href="#contact" class="nav-cta">Let's Talk</a>
</nav>
