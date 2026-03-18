<section id="contact" class="vibe-contact">
    <div style="max-width: 800px; margin: 0 auto; text-align: center;">
        <h2 style="font-size: 3rem; margin-bottom: 24px;"><?= htmlspecialchars($data['contact_title']) ?></h2>
        <p style="font-size: 1.25rem; color: #4b5563; margin-bottom: 60px;"><?= htmlspecialchars($data['contact_text']) ?></p>
        
        <form id="contact-form" style="display: grid; gap: 24px; text-align: left;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px;">Name</label>
                    <input type="text" id="form-name" required style="width: 100%; padding: 14px; border: 1px solid #e5e7eb; border-radius: 12px; font-size: 1rem;">
                </div>
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px;">Email</label>
                    <input type="email" id="form-email" required style="width: 100%; padding: 14px; border: 1px solid #e5e7eb; border-radius: 12px; font-size: 1rem;">
                </div>
            </div>
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 8px;">Message</label>
                <textarea id="form-message" rows="5" required style="width: 100%; padding: 14px; border: 1px solid #e5e7eb; border-radius: 12px; font-size: 1rem; resize: none;"></textarea>
            </div>
            <button type="submit" class="vibe-cta" style="border: none; cursor: pointer; font-size: 1.1rem;">Send Message</button>
        </form>
    </div>
</section>
