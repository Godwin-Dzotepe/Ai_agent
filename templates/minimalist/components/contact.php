<?php
/**
 * Contact Component - Minimalist Template
 */
?>
<section id="contact" class="contact">
    <p class="section-title" style="color: #555; margin-bottom: 2rem;">Get in touch</p>
    <h2><?= htmlspecialchars($data['contact_title']) ?></h2>
    <p style="color: #ccc; margin-bottom: 1rem; max-width: 600px; margin-left: auto; margin-right: auto; font-size: 1.1rem;"><?= htmlspecialchars($data['contact_text']) ?></p>
    
    <?php if (!empty($data['whatsapp'])): ?>
    <div class="contact-container">
        <form id="contact-form" class="portfolio-contact-form">
            <div class="form-group">
                <input type="text" id="form-name" placeholder="Your Name" required>
            </div>
            <div class="form-group">
                <input type="email" id="form-email" placeholder="Your Email" required>
            </div>
            <div class="form-group">
                <textarea id="form-message" placeholder="Your Message" rows="5" required></textarea>
            </div>
            <button type="submit" class="submit-btn">Send Message</button>
        </form>
    </div>
    <?php endif; ?>
    
    <div style="margin-top: 4rem;">
        <a href="mailto:<?= htmlspecialchars($data['email']) ?>" style="font-size: 1.2rem; text-decoration: underline;"><?= htmlspecialchars($data['email']) ?></a>
    </div>
</section>
