<?php
/**
 * Component-Based Template Renderer
 * Renders portfolio templates using PHP components
 * 
 * Template Structure:
 * /templates/{template_name}/
 *   ├── index.php        (Main layout)
 *   ├── style.css        (Template styles)
 *   └── components/
 *       ├── header.php
 *       ├── hero.php
 *       ├── about.php
 *       ├── services.php
 *       ├── projects.php
 *       ├── skills.php
 *       ├── testimonials.php
 *       ├── contact.php
 *       └── footer.php
 */

class ComponentRenderer {
    private $template_dir;
    private $data = [];
    private $portfolio;
    private $content;
    private $images;
    
    public function __construct() {
        $this->template_dir = __DIR__ . '/../templates/';
    }
    
    /**
     * Load portfolio data and prepare for rendering
     */
    public function loadPortfolio($portfolio) {
        $this->portfolio = $portfolio;
        
        // Parse content_json if available
        if (!empty($portfolio['content_json'])) {
            $this->content = json_decode($portfolio['content_json'], true);
            $this->images = $this->content['generated_images'] ?? [];
        } else {
            $this->content = $this->createLegacyContent($portfolio);
            $this->images = [];
        }
        
        // Build data array for components
        $this->buildDataArray();
        
        return $this;
    }
    
    /**
     * Create content structure from legacy portfolio data
     */
    private function createLegacyContent($portfolio) {
        return [
            'meta' => [
                'name' => $portfolio['title'] ?? 'My Portfolio',
                'email' => ''
            ],
            'hero' => [
                'headline' => $portfolio['title'] ?? 'Creative Professional',
                'subheadline' => $portfolio['description'] ?? ''
            ],
            'about' => [
                'full_bio' => $portfolio['about_text'] ?? $portfolio['description'] ?? ''
            ],
            'projects' => [
                ['title' => $portfolio['p1_title'] ?? '', 'description' => $portfolio['p1_desc'] ?? ''],
                ['title' => $portfolio['p2_title'] ?? '', 'description' => $portfolio['p2_desc'] ?? '']
            ],
            'contact' => [
                'social_links' => [
                    'github' => $portfolio['github'] ?? '',
                    'linkedin' => $portfolio['linkedin'] ?? ''
                ]
            ],
            'color_scheme' => [
                'primary' => $portfolio['primary_color'] ?? '#6366f1'
            ]
        ];
    }
    
    /**
     * Build unified data array for all components
     */
    private function buildDataArray() {
        $c = $this->content;
        $p = $this->portfolio;
        
        // Extract contact methods
        $phone = '';
        $whatsapp = '';
        if (isset($c['contact']['methods'])) {
            foreach ($c['contact']['methods'] as $method) {
                if ($method['type'] === 'phone') {
                    $phone = $method['value'];
                } elseif ($method['type'] === 'whatsapp') {
                    $whatsapp = $method['value'];
                }
            }
        }
        
        // Images
        $logo_url = $c['meta']['logo_url'] ?? '';
        $profile_image = $this->images['profile']['url'] ?? $logo_url ?? 
            'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=600&q=80';
        $hero_bg = $this->images['hero_background']['url'] ?? 
            'https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=1920&q=80';
        $about_image = $this->images['about']['url'] ?? 
            'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=800&q=80';
        
        $display_name = $c['meta']['portfolio_name'] ?? $c['meta']['name'] ?? $p['title'] ?? 'My Portfolio';
        
        // Build comprehensive data array
        $this->data = [
            // Meta
            'full_name' => $display_name,
            'name' => $display_name,
            'portfolio_name' => $display_name,
            'title' => $display_name,
            'brand_name' => $display_name,
            'tagline' => $c['meta']['tagline'] ?? '',
            'role' => $c['meta']['role'] ?? $c['hero']['role'] ?? 'Creative Professional',
            
            // Contact Info
            'email' => $c['meta']['email'] ?? $c['contact']['methods'][0]['value'] ?? 'hello@example.com',
            'location' => $c['meta']['location'] ?? '',
            'phone' => $phone,
            'whatsapp' => $whatsapp,
            
            // Social Links
            'github' => $c['contact']['social_links']['github'] ?? '#',
            'linkedin' => $c['contact']['social_links']['linkedin'] ?? '#',
            'twitter' => $c['contact']['social_links']['twitter'] ?? '#',
            'instagram' => $c['contact']['social_links']['instagram'] ?? '#',
            'dribbble' => $c['contact']['social_links']['dribbble'] ?? '#',
            
            // Images
            'logo' => $logo_url ?: $profile_image,
            'profile_image' => $profile_image,
            'hero_background' => $hero_bg,
            'about_image' => $about_image,
            
            // Hero Section
            'hero_headline' => $c['hero']['headline'] ?? $p['title'] ?? 'Creative Professional',
            'hero_subheadline' => $c['hero']['subheadline'] ?? $p['description'] ?? '',
            'hero_cta' => $c['hero']['cta_primary'] ?? $p['cta_text'] ?? 'View My Work',
            'hero_cta_secondary' => $c['hero']['cta_secondary'] ?? 'Get In Touch',
            
            // About Section
            'about_title' => 'About Me',
            'about_content' => $c['about']['full_bio'] ?? $p['about_text'] ?? '',
            'about_intro' => $c['about']['intro'] ?? $p['description'] ?? '',
            
            // Skills Section
            'skills_title' => 'Skills & Expertise',
            'skills' => $this->getSkillsArray(),
            
            // Services Section
            'services_title' => 'Services',
            'services' => $c['services'] ?? [],
            
            // Projects Section
            'projects_title' => 'Featured Projects',
            'projects' => $this->prepareProjects($c['projects'] ?? []),
            
            // Testimonials Section
            'testimonials_title' => 'Client Testimonials',
            'testimonials' => $c['testimonials'] ?? [],
            
            // Contact Section
            'contact_title' => $c['contact']['title'] ?? 'Let\'s Work Together',
            'contact_text' => $c['contact']['text'] ?? 'Ready to start your next project? Get in touch and let\'s create something amazing.',
            
            // Footer
            'footer_bio' => $c['about']['intro'] ?? $p['description'] ?? '',
            'copyright_year' => date('Y'),
            
            // Colors
            'primary_color' => $c['color_scheme']['primary'] ?? $p['primary_color'] ?? '#6366f1',
            'secondary_color' => $c['color_scheme']['secondary'] ?? '#8b5cf6',
            'accent_color' => $c['color_scheme']['accent'] ?? '#a855f7',
        ];
    }
    
    /**
     * Get skills as structured array
     */
    private function getSkillsArray() {
        $c = $this->content;
        $skills = [];
        
        if (isset($c['skills']['categories'])) {
            foreach ($c['skills']['categories'] as $category) {
                foreach ($category['items'] ?? [] as $skill) {
                    $skills[] = ['name' => $skill, 'level' => 'Expert'];
                }
            }
        } elseif (isset($c['skills']) && is_array($c['skills'])) {
            foreach ($c['skills'] as $skill) {
                if (is_string($skill)) {
                    $skills[] = ['name' => $skill, 'level' => 'Expert'];
                }
            }
        }
        
        return $skills;
    }
    
    /**
     * Prepare projects with images
     */
    private function prepareProjects($projects) {
        $prepared = [];
        $default_images = [
            'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1551650975-87deedd944c3?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1559028012-481c04fa702d?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=800&q=80'
        ];
        
        foreach ($projects as $index => $project) {
            $image = $this->images['projects'][$index]['url'] ?? $default_images[$index % count($default_images)];
            $prepared[] = [
                'title' => $project['title'] ?? 'Project ' . ($index + 1),
                'description' => $project['description'] ?? '',
                'technologies' => $project['technologies'] ?? [],
                'image' => $image,
                'link' => $project['link'] ?? '#'
            ];
        }
        
        return $prepared;
    }
    
    /**
     * Render portfolio with component-based template
     */
    public function render($template_name = null) {
        $template_name = $template_name ?? $this->portfolio['template_name'] ?? 'modern_dark';
        $template_path = $this->template_dir . $template_name . '/';
        
        // Check if new component-based template exists
        if (file_exists($template_path . 'index.php')) {
            return $this->renderComponentTemplate($template_name, $template_path);
        }
        
        // Fall back to legacy HTML template
        return $this->renderLegacyTemplate($template_name);
    }
    
    /**
     * Render component-based template
     */
    private function renderComponentTemplate($template_name, $template_path) {
        // Make data available to components
        $data = $this->data;
        
        // Load CSS
        $css = '';
        if (file_exists($template_path . 'style.css')) {
            $css = file_get_contents($template_path . 'style.css');
        }
        
        // Start output buffering
        ob_start();
        
        // Include the main template file
        include $template_path . 'index.php';
        
        // Get the output
        $content = ob_get_clean();
        
        // Inject CSS into the content
        if ($css) {
            $content = "<style>{$css}</style>" . $content;
        }
        
        return $content;
    }
    
    /**
     * Render a single component
     */
    public function component($name, $template_name = null) {
        $template_name = $template_name ?? $this->portfolio['template_name'] ?? 'modern_dark';
        $component_path = $this->template_dir . $template_name . '/components/' . $name . '.php';
        
        if (!file_exists($component_path)) {
            return "<!-- Component {$name} not found -->";
        }
        
        // Make data available to component
        $data = $this->data;
        
        ob_start();
        include $component_path;
        return ob_get_clean();
    }
    
    /**
     * Render legacy HTML template (backward compatibility)
     */
    private function renderLegacyTemplate($template_name) {
        $template_file = $this->template_dir . $template_name . '.html';
        
        if (!file_exists($template_file)) {
            $template_file = $this->template_dir . 'minimalist.html';
        }
        
        $template = file_get_contents($template_file);
        
        // Replace simple placeholders
        foreach ($this->data as $key => $value) {
            if (!is_array($value)) {
                $template = str_replace('{{' . $key . '}}', htmlspecialchars($value ?? ''), $template);
            }
        }
        
        // Replace dynamic sections
        $template = $this->replaceProjects($template);
        $template = $this->replaceServices($template);
        $template = $this->replaceSkills($template);
        $template = $this->replaceTestimonials($template);
        
        // Contact form
        if (strpos($template, '{{contact_form}}') !== false) {
            $template = str_replace('{{contact_form}}', $this->renderContactForm(), $template);
        }
        
        return $template;
    }
    
    /**
     * Generate loop HTML for projects
     */
    public function projectsLoop($card_template = null) {
        $html = '';
        
        foreach ($this->data['projects'] as $project) {
            if ($card_template) {
                $card = $card_template;
                $card = str_replace('{title}', htmlspecialchars($project['title']), $card);
                $card = str_replace('{description}', htmlspecialchars($project['description']), $card);
                $card = str_replace('{image}', htmlspecialchars($project['image']), $card);
                $card = str_replace('{link}', htmlspecialchars($project['link']), $card);
                $card = str_replace('{technologies}', $this->renderTechnologies($project['technologies']), $card);
                $html .= $card;
            } else {
                $html .= $this->defaultProjectCard($project);
            }
        }
        
        return $html;
    }
    
    /**
     * Generate loop HTML for services
     */
    public function servicesLoop($card_template = null) {
        $html = '';
        
        foreach ($this->data['services'] as $service) {
            if ($card_template) {
                $card = $card_template;
                $card = str_replace('{title}', htmlspecialchars($service['title'] ?? ''), $card);
                $card = str_replace('{description}', htmlspecialchars($service['description'] ?? ''), $card);
                $card = str_replace('{icon}', htmlspecialchars($service['icon'] ?? 'zap'), $card);
                $html .= $card;
            } else {
                $html .= $this->defaultServiceCard($service);
            }
        }
        
        return $html;
    }
    
    /**
     * Generate loop HTML for skills
     */
    public function skillsLoop($item_template = null) {
        $html = '';
        
        foreach ($this->data['skills'] as $skill) {
            if ($item_template) {
                $item = $item_template;
                $item = str_replace('{name}', htmlspecialchars($skill['name']), $item);
                $item = str_replace('{level}', htmlspecialchars($skill['level'] ?? 'Expert'), $item);
                $html .= $item;
            } else {
                $html .= '<span class="skill-tag">' . htmlspecialchars($skill['name']) . '</span>';
            }
        }
        
        return $html;
    }
    
    /**
     * Generate skills list formatted differently
     */
    public function skillsList() {
        $html = '<ul class="skills-list">';
        foreach ($this->data['skills'] as $skill) {
            $html .= '<li>' . htmlspecialchars($skill['name']) . '</li>';
        }
        $html .= '</ul>';
        return $html;
    }
    
    /**
     * Generate loop HTML for testimonials
     */
    public function testimonialsLoop($card_template = null) {
        $html = '';
        
        foreach ($this->data['testimonials'] as $testimonial) {
            if ($card_template) {
                $card = $card_template;
                $card = str_replace('{quote}', htmlspecialchars($testimonial['quote'] ?? ''), $card);
                $card = str_replace('{author}', htmlspecialchars($testimonial['author'] ?? ''), $card);
                $card = str_replace('{role}', htmlspecialchars($testimonial['role'] ?? ''), $card);
                $card = str_replace('{company}', htmlspecialchars($testimonial['company'] ?? ''), $card);
                $html .= $card;
            } else {
                $html .= $this->defaultTestimonialCard($testimonial);
            }
        }
        
        return $html;
    }
    
    /**
     * Get a single data value
     */
    public function get($key, $default = '') {
        return $this->data[$key] ?? $default;
    }
    
    /**
     * Output escaped value
     */
    public function e($key, $default = '') {
        return htmlspecialchars($this->get($key, $default));
    }
    
    // Default card templates
    private function defaultProjectCard($project) {
        return '
        <div class="project-card">
            <img src="' . htmlspecialchars($project['image']) . '" alt="' . htmlspecialchars($project['title']) . '">
            <div class="project-info">
                <h3>' . htmlspecialchars($project['title']) . '</h3>
                <p>' . htmlspecialchars($project['description']) . '</p>
                ' . $this->renderTechnologies($project['technologies']) . '
            </div>
        </div>';
    }
    
    private function defaultServiceCard($service) {
        return '
        <div class="service-card">
            <div class="service-icon">
                <i data-lucide="' . htmlspecialchars($service['icon'] ?? 'zap') . '"></i>
            </div>
            <h3>' . htmlspecialchars($service['title'] ?? '') . '</h3>
            <p>' . htmlspecialchars($service['description'] ?? '') . '</p>
        </div>';
    }
    
    private function defaultTestimonialCard($testimonial) {
        return '
        <div class="testimonial-card">
            <p class="testimonial-quote">"' . htmlspecialchars($testimonial['quote'] ?? '') . '"</p>
            <div class="testimonial-author">
                <strong>' . htmlspecialchars($testimonial['author'] ?? '') . '</strong>
                <span>' . htmlspecialchars($testimonial['role'] ?? '') . ' at ' . htmlspecialchars($testimonial['company'] ?? '') . '</span>
            </div>
        </div>';
    }
    
    private function renderTechnologies($technologies) {
        if (empty($technologies)) return '';
        
        $html = '<div class="project-tech">';
        foreach ($technologies as $tech) {
            $html .= '<span class="tech-tag">' . htmlspecialchars($tech) . '</span>';
        }
        $html .= '</div>';
        
        return $html;
    }
    
    // Legacy replacement methods for backward compatibility
    private function replaceProjects($template) {
        if (strpos($template, '{{projects_grid}}') === false) {
            return $template;
        }
        return str_replace('{{projects_grid}}', $this->projectsLoop(), $template);
    }
    
    private function replaceServices($template) {
        if (strpos($template, '{{services_grid}}') === false) {
            return $template;
        }
        return str_replace('{{services_grid}}', $this->servicesLoop(), $template);
    }
    
    private function replaceSkills($template) {
        if (strpos($template, '{{skills}}') === false && strpos($template, '{{skills_list}}') === false) {
            return $template;
        }
        $template = str_replace('{{skills}}', $this->skillsLoop(), $template);
        $template = str_replace('{{skills_list}}', $this->skillsList(), $template);
        return $template;
    }
    
    private function replaceTestimonials($template) {
        if (strpos($template, '{{testimonials_grid}}') === false) {
            return $template;
        }
        return str_replace('{{testimonials_grid}}', $this->testimonialsLoop(), $template);
    }
    
    private function renderContactForm() {
        return '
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
        </form>';
    }
    
    /**
     * Render full HTML page
     */
    public function renderFullPage($template_name = null) {
        $content = $this->render($template_name);
        $name = $this->data['name'] ?? 'Portfolio';
        $description = $this->data['tagline'] ?? $this->data['hero_subheadline'] ?? '';
        
        return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$name} - Portfolio</title>
    <meta name="description" content="{$description}">
    <meta property="og:title" content="{$name} - Portfolio">
    <meta property="og:description" content="{$description}">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        .tech-tag { 
            display: inline-block; 
            padding: 4px 12px; 
            background: rgba(99, 102, 241, 0.1); 
            border-radius: 20px; 
            font-size: 0.75rem; 
            margin-right: 8px; 
            margin-top: 8px;
        }
        .project-tech { margin-top: 12px; }
    </style>
</head>
<body>
    {$content}
    <script>lucide.createIcons();</script>
    {$this->renderWhatsAppScript()}
</body>
</html>
HTML;
    }
    
    private function renderWhatsAppScript() {
        $whatsapp = $this->data['whatsapp'] ?? '';
        return "
        <script id='whatsapp_helper'>
        document.addEventListener('DOMContentLoaded', function() {
            const contactForm = document.getElementById('contact-form');
            if (contactForm) {
                contactForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const name = document.getElementById('form-name').value;
                    const email = document.getElementById('form-email').value;
                    const message = document.getElementById('form-message').value;
                    const whatsappNumber = '{$whatsapp}';
                    if (whatsappNumber) {
                        const text = 'Hello, I am ' + name + ' (' + email + '). ' + message;
                        const encodedText = encodeURIComponent(text);
                        window.open('https://wa.me/' + whatsappNumber.replace(/\\D/g, '') + '?text=' + encodedText, '_blank');
                    } else {
                        alert('Contacting via WhatsApp is not available. Please use email.');
                    }
                });
            }
        });
        </script>";
    }
    
    /**
     * Export as static HTML
     */
    public function exportHTML($template_name = null) {
        return $this->renderFullPage($template_name);
    }
}
