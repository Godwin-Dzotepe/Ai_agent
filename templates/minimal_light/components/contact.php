<?php
/**
 * Contact Component - Minimal Light Template
 */
$email = htmlspecialchars($data['email'] ?? 'hello@example.com');
$contact_title = htmlspecialchars($data['contact_title'] ?? "Let's Work Together");
$contact_text = htmlspecialchars($data['contact_text'] ?? "I'd love to hear about your project. Let's create something amazing together.");
?>
<section class="contact" id="contact">
    <h2><?= $contact_title ?></h2>
    <p><?= $contact_text ?></p>
    <a href="mailto:<?= $email ?>" class="contact-email"><?= $email ?></a>
    
    <form class="contact-form">
        <input type="text" placeholder="Your Name" required>
        <input type="email" placeholder="Your Email" required>
        <textarea rows="5" placeholder="Your Message" required></textarea>
        <button type="submit">Send Message</button>
    </form>
</section>
