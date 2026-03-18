<?php
/**
 * Enhanced Template Renderer
 * Renders portfolio templates with AI-generated content and images
 */

class TemplateRenderer {
    private $template_dir;
    private $content;
    private $images;
    private $portfolio;
    
    public function __construct() {
        $this->template_dir = __DIR__ . '/../templates/';
    }
    
    /**
     * Load portfolio data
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
     * Render portfolio with template
     * Supports both legacy HTML templates and new component-based PHP templates
     */
    public function render($template_name = null) {
        $template_name = $template_name ?? $this->portfolio['template_name'] ?? 'minimalist';
        
        // Check for new component-based template first
        $component_path = $this->template_dir . $template_name . '/index.php';
        if (file_exists($component_path)) {
            return $this->renderComponentTemplate($template_name, $component_path);
        }
        
        // Fall back to legacy HTML template
        $template_file = $this->template_dir . $template_name . '.html';
        
        if (!file_exists($template_file)) {
            $template_file = $this->template_dir . 'minimalist.html';
        }
        
        $template = file_get_contents($template_file);
        
        // Replace all placeholders with content
        $html = $this->replacePlaceholders($template);
        
        return $html;
    }
    
    /**
     * Render component-based PHP template
     */
    private function renderComponentTemplate($template_name, $index_path) {
        // Build data array for components
        $data = $this->buildComponentData();
        
        // Load CSS if exists
        $css_path = $this->template_dir . $template_name . '/style.css';
        $css = '';
        if (file_exists($css_path)) {
            $css = file_get_contents($css_path);
            // Replace PHP variables in CSS (for dynamic colors)
            $css = preg_replace_callback('/\<\?=\s*\$data\[\'(\w+)\'\].*?\?\>/', function($matches) use ($data) {
                return $data[$matches[1]] ?? '';
            }, $css);
        }
        
        // Start output buffering and render the template
        ob_start();
        include $index_path;
        $content = ob_get_clean();
        
        // Inject CSS at the beginning
        if ($css) {
            $content = "<style>{$css}</style>" . $content;
        }
        
        return $content;
    }
    
    /**
     * Build data array for component templates
     */
    private function buildComponentData() {
        $replacements = $this->buildReplacements();
        $c = $this->content;
        
        // Add arrays for loops
        $data = $replacements;
        
        // Skills array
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
        $data['skills'] = $skills;
        
        // Services array
        $data['services'] = $c['services'] ?? [];
        
        // Projects array with images
        $projects = [];
        $default_images = [
            'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1551650975-87deedd944c3?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1559028012-481c04fa702d?auto=format&fit=crop&w=800&q=80',
        ];
        
        foreach ($c['projects'] ?? [] as $index => $project) {
            $image = $this->images['projects'][$index]['url'] ?? $default_images[$index % count($default_images)];
            $projects[] = [
                'title' => $project['title'] ?? 'Project ' . ($index + 1),
                'description' => $project['description'] ?? '',
                'technologies' => $project['technologies'] ?? [],
                'image' => $image,
                'link' => $project['link'] ?? '#'
            ];
        }
        $data['projects'] = $projects;
        
        // Testimonials array
        $data['testimonials'] = $c['testimonials'] ?? [];
        
        // Additional data fields for components
        $data['hero_headline'] = $c['hero']['headline'] ?? $this->portfolio['title'] ?? 'Creative Professional';
        $data['hero_subheadline'] = $c['hero']['subheadline'] ?? $this->portfolio['description'] ?? '';
        $data['hero_cta'] = $c['hero']['cta_primary'] ?? $this->portfolio['cta_text'] ?? 'View My Work';
        $data['hero_cta_secondary'] = $c['hero']['cta_secondary'] ?? 'Get In Touch';
        $data['about_intro'] = $c['about']['intro'] ?? $this->portfolio['description'] ?? '';
        $data['about_content'] = $c['about']['full_bio'] ?? $this->portfolio['about_text'] ?? '';
        $data['about_image'] = $this->images['about']['url'] ?? 
            'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=800&q=80';
        $data['copyright_year'] = date('Y');
        $data['services_title'] = 'Services';
        $data['skills_title'] = 'Skills & Expertise';
        $data['projects_title'] = 'Featured Projects';
        $data['testimonials_title'] = 'Client Testimonials';
        
        return $data;
    }
    
    /**
     * Replace all placeholders with content
     */
    private function replacePlaceholders($template) {
        $replacements = $this->buildReplacements();

        // Replace simple placeholders {{key}}
        foreach ($replacements as $key => $value) {
            $template = str_replace('{{' . $key . '}}', htmlspecialchars($value ?? ''), $template);
        }

        // Replace dynamic sections
        $template = $this->replaceProjects($template);
        $template = $this->replaceServices($template);
        $template = $this->replaceSkills($template);
        $template = $this->replaceTestimonials($template);
        $template = $this->replaceImages($template);

        // Ensure Contact Form and WhatsApp Script exist
        if (strpos($template, '{{contact_form}}') !== false) {
            $template = str_replace('{{contact_form}}', $this->renderContactForm(), $template);
        }

        // Append WhatsApp Script if not present
        if (strpos($template, 'whatsapp_helper') === false) {
            $template .= $this->renderWhatsAppScript();
        }

        return $template;
    }

    /**
     * Render a standard contact form
     */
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
     * Render JavaScript to handle WhatsApp redirect
     */
    private function renderWhatsAppScript() {
        $whatsapp = $this->buildReplacements()['whatsapp'] ?? '';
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
                    const whatsappNumber = '$whatsapp';

                    if (whatsappNumber) {
                        const text = 'Hello, I am ' + name + ' (' + email + '). ' + message;
                        const encodedText = encodeURIComponent(text);
                        window.open('https://wa.me/' + whatsappNumber.replace(/\D/g, '') + '?text=' + encodedText, '_blank');
                    } else {
                        alert('Contacting via WhatsApp is not available. Please use email.');
                    }
                });
            }
        });
        </script>";
    }
    
    /**
     * Build replacement map from content
     */
    private function buildReplacements() {
        $c = $this->content;
        $p = $this->portfolio;
        
        // Extract contact methods
        $phone = '';
        $whatsapp = '';
        $phone_call = '';
        if (isset($c['contact']['methods'])) {
            foreach ($c['contact']['methods'] as $method) {
                if ($method['type'] === 'phone') {
                    $phone_call = $method['value'];
                    $phone = $method['value'];
                } elseif ($method['type'] === 'whatsapp') {
                    $whatsapp = $method['value'];
                }
            }
        }
        
        // Logo and Images
        $logo_url = $c['meta']['logo_url'] ?? '';
        $profile_image = $this->images['profile']['url'] ?? $logo_url ?? 
            'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=600&q=80';
        
        $display_name = $c['meta']['portfolio_name'] ?? $c['meta']['name'] ?? $p['title'] ?? 'My Portfolio';
        
        // Extract social links
        $github = $c['contact']['social_links']['github'] ?? '';
        $linkedin = $c['contact']['social_links']['linkedin'] ?? '';
        $twitter = $c['contact']['social_links']['twitter'] ?? '';
        
        return [
            // Meta
            'name' => $display_name,
            'portfolio_name' => $display_name,
            'title' => $display_name,
            'brand_name' => $display_name,
            'tagline' => $c['meta']['tagline'] ?? '',
            'role' => $c['meta']['role'] ?? $c['hero']['role'] ?? 'Creative Professional',
            'email' => $c['meta']['email'] ?? $c['contact']['methods'][0]['value'] ?? 'hello@example.com',
            'location' => $c['meta']['location'] ?? '',
            'phone' => $phone,
            'whatsapp' => $whatsapp,
            'phone_call' => $phone_call,
            'logo' => $logo_url ?: $profile_image,
            'user_logo' => $logo_url ?: $profile_image,
            'skills' => $this->getSkillsPlainText(),
            'services' => $this->getServicesPlainText(),
            
            // Social Links
            'github' => $github,
            'linkedin' => $linkedin,
            'twitter' => $twitter,
            
            // Hero
            'headline' => $c['hero']['headline'] ?? $p['title'] ?? 'Creative Professional',
            'subheadline' => $c['hero']['subheadline'] ?? $p['description'] ?? '',
            'cta_primary' => $c['hero']['cta_primary'] ?? $p['cta_text'] ?? 'View My Work',
            'cta_secondary' => $c['hero']['cta_secondary'] ?? 'Get In Touch',
            
            // About
            'bio' => $c['about']['intro'] ?? $p['description'] ?? '',
            'about_text' => $c['about']['full_bio'] ?? $p['about_text'] ?? '',
            'about_text_2' => $c['about']['highlights_text'] ?? '',
            'about_title' => 'About Me',
            'profile_image' => $profile_image,
            
            // Contact
            'contact_title' => $c['contact']['title'] ?? 'Let\'s Work Together',
            'contact_text' => $c['contact']['text'] ?? 'Ready to start your next project? Get in touch and let\'s create something amazing.',
            
            // Colors
            'primary_color' => $c['color_scheme']['primary'] ?? $p['primary_color'] ?? '#6366f1',
            'secondary_color' => $c['color_scheme']['secondary'] ?? '#8b5cf6',
            'accent_color' => $c['color_scheme']['accent'] ?? '#a855f7',
        ];
    }
    
    private function getSkillsPlainText() {
        $c = $this->content;
        $skills_plain = '';
        if (isset($c['skills']['categories'])) {
            foreach ($c['skills']['categories'] as $category) {
                $skills_plain .= implode(', ', $category['items'] ?? []) . ', ';
            }
            $skills_plain = rtrim($skills_plain, ', ');
        } elseif (isset($c['skills']) && is_array($c['skills'])) {
            $skills_plain = implode(', ', $c['skills']);
        }
        return $skills_plain;
    }
    
    private function getServicesPlainText() {
        $c = $this->content;
        $services_plain = '';
        if (isset($c['services']) && is_array($c['services'])) {
            foreach ($c['services'] as $service) {
                $services_plain .= ($service['title'] ?? '') . ', ';
            }
            $services_plain = rtrim($services_plain, ', ');
        }
        return $services_plain;
    }
    
    /**
     * Replace projects section
     */
    private function replaceProjects($template) {
        if (!isset($this->content['projects']) || !is_array($this->content['projects'])) {
            return $template;
        }
        
        $projects = $this->content['projects'];
        $project_html = '';
        
        foreach ($projects as $index => $project) {
            // Get image for this project
            $image = $this->getProjectImage($index);
            
            $project_html .= '
            <div class="project-card">
                <img src="' . htmlspecialchars($image) . '" alt="' . htmlspecialchars($project['title'] ?? 'Project') . '">
                <h3>' . htmlspecialchars($project['title'] ?? '') . '</h3>
                <p>' . htmlspecialchars($project['description'] ?? '') . '</p>
                ' . $this->renderTechnologies($project['technologies'] ?? []) . '
            </div>';
        }
        
        // Replace {{projects_grid}} placeholder
        $template = str_replace('{{projects_grid}}', $project_html, $template);
        
        return $template;
    }
    
    /**
     * Replace services section
     */
    private function replaceServices($template) {
        if (!isset($this->content['services']) || !is_array($this->content['services'])) {
            return $template;
        }
        
        $services = $this->content['services'];
        $services_html = '';
        
        foreach ($services as $service) {
            $icon = $service['icon'] ?? 'zap';
            $services_html .= '
            <div class="service-card">
                <div class="service-icon">
                    <i data-lucide="' . htmlspecialchars($icon) . '"></i>
                </div>
                <h3>' . htmlspecialchars($service['title'] ?? '') . '</h3>
                <p>' . htmlspecialchars($service['description'] ?? '') . '</p>
            </div>';
        }
        
        $template = str_replace('{{services_grid}}', $services_html, $template);
        
        return $template;
    }
    
    /**
     * Replace skills section
     */
    private function replaceSkills($template) {
        $skills_html = '';
        
        // Check for skills in content
        if (isset($this->content['skills']['categories'])) {
            foreach ($this->content['skills']['categories'] as $category) {
                foreach ($category['items'] ?? [] as $skill) {
                    $skills_html .= '<span class="skill-tag">' . htmlspecialchars($skill) . '</span>';
                }
            }
        } elseif (isset($this->content['skills']) && is_array($this->content['skills'])) {
            foreach ($this->content['skills'] as $skill) {
                if (is_string($skill)) {
                    $skills_html .= '<span class="skill-tag">' . htmlspecialchars($skill) . '</span>';
                }
            }
        }
        
        $template = str_replace('{{skills}}', $skills_html, $template);
        
        return $template;
    }
    
    /**
     * Replace testimonials section
     */
    private function replaceTestimonials($template) {
        if (!isset($this->content['testimonials']) || !is_array($this->content['testimonials'])) {
            return $template;
        }
        
        $testimonials_html = '';
        
        foreach ($this->content['testimonials'] as $testimonial) {
            $testimonials_html .= '
            <div class="testimonial-card">
                <p class="testimonial-quote">"' . htmlspecialchars($testimonial['quote'] ?? '') . '"</p>
                <div class="testimonial-author">
                    <strong>' . htmlspecialchars($testimonial['author'] ?? '') . '</strong>
                    <span>' . htmlspecialchars($testimonial['role'] ?? '') . ' at ' . htmlspecialchars($testimonial['company'] ?? '') . '</span>
                </div>
            </div>';
        }
        
        $template = str_replace('{{testimonials_grid}}', $testimonials_html, $template);
        
        return $template;
    }
    
    /**
     * Replace image placeholders with AI-generated or fallback images
     */
    private function replaceImages($template) {
        // Hero background
        $hero_bg = $this->images['hero_background']['url'] ?? 
            'https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=1920&q=80';
        $template = str_replace('{{hero_background}}', $hero_bg, $template);
        
        // Profile image
        $profile = $this->images['profile']['url'] ?? 
            'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=600&q=80';
        $template = str_replace('{{profile_image}}', $profile, $template);
        
        // About image
        $about_img = $this->images['about']['url'] ?? 
            'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=800&q=80';
        $template = str_replace('{{about_image}}', $about_img, $template);
        
        return $template;
    }
    
    /**
     * Get image for a specific project
     */
    private function getProjectImage($index) {
        // Check for generated image
        if (isset($this->images['projects'][$index]['url'])) {
            return $this->images['projects'][$index]['url'];
        }
        
        // Default project images
        $defaults = [
            'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1551650975-87deedd944c3?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1559028012-481c04fa702d?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=800&q=80'
        ];
        
        return $defaults[$index % count($defaults)];
    }
    
    /**
     * Render technology tags
     */
    private function renderTechnologies($technologies) {
        if (empty($technologies)) return '';
        
        $html = '<div class="project-tech">';
        foreach ($technologies as $tech) {
            $html .= '<span class="tech-tag">' . htmlspecialchars($tech) . '</span>';
        }
        $html .= '</div>';
        
        return $html;
    }
    
    /**
     * Generate full HTML page with template
     */
    public function renderFullPage($template_name = null) {
        $content = $this->render($template_name);
        $name = $this->content['meta']['name'] ?? 'Portfolio';
        $description = $this->content['meta']['tagline'] ?? $this->content['hero']['subheadline'] ?? '';
        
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
</body>
</html>
HTML;
    }
    
    /**
     * Export portfolio as static HTML
     */
    public function exportHTML($template_name = null) {
        return $this->renderFullPage($template_name);
    }
}
