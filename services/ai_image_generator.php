<?php
/**
 * AI Image Generator Service
 * Generates images for portfolio using multiple AI services
 */

class AIImageGenerator {
    private $pdo;
    private $gemini_api_key;
    private $stability_api_key;
    private $upload_dir;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->loadApiKeys();
        $this->upload_dir = __DIR__ . '/../uploads/generated/';
        
        if (!is_dir($this->upload_dir)) {
            mkdir($this->upload_dir, 0755, true);
        }
    }
    
    private function loadApiKeys() {
        // Load Gemini API key
        $stmt = $this->pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = 'gemini_api_key'");
        $stmt->execute();
        $this->gemini_api_key = trim($stmt->fetchColumn() ?: '');
        
        // Load Stability AI key (optional)
        $stmt = $this->pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = 'stability_api_key'");
        $stmt->execute();
        $this->stability_api_key = trim($stmt->fetchColumn() ?: '');
    }
    
    /**
     * Generate image from prompt - uses multiple fallbacks
     */
    public function generateImage($prompt, $style = 'modern', $size = '1024x1024') {
        // Clean and enhance the prompt
        $enhanced_prompt = $this->enhancePrompt($prompt, $style);
        
        // Try different methods in order of preference
        $methods = [
            'gemini_imagen' => fn() => $this->generateWithGemini($enhanced_prompt),
            'stability' => fn() => $this->generateWithStability($enhanced_prompt, $size),
            'unsplash' => fn() => $this->getUnsplashImage($prompt),
            'placeholder' => fn() => $this->generatePlaceholder($prompt, $size)
        ];
        
        foreach ($methods as $method_name => $method) {
            try {
                $result = $method();
                if ($result) {
                    return [
                        'success' => true,
                        'url' => $result,
                        'method' => $method_name
                    ];
                }
            } catch (Exception $e) {
                error_log("Image generation failed with $method_name: " . $e->getMessage());
                continue;
            }
        }
        
        return [
            'success' => false,
            'url' => $this->getDefaultImage($style),
            'method' => 'default'
        ];
    }
    
    /**
     * Enhance prompt for better image generation
     */
    private function enhancePrompt($prompt, $style) {
        $style_modifiers = [
            'modern' => 'modern, clean, minimalist design, professional, high quality',
            'creative' => 'creative, artistic, vibrant colors, dynamic composition',
            'corporate' => 'corporate, professional, business, clean lines, sophisticated',
            'tech' => 'futuristic, technology, digital, sleek, innovative',
            'minimal' => 'minimalist, simple, elegant, white space, refined',
            'abstract' => 'abstract, geometric shapes, artistic, contemporary'
        ];
        
        $modifier = $style_modifiers[$style] ?? $style_modifiers['modern'];
        
        return "$prompt, $modifier, 8k resolution, photorealistic";
    }
    
    /**
     * Generate image using Gemini Imagen API with retry logic
     */
    private function generateWithGemini($prompt, $retry_count = 0) {
        if (!$this->gemini_api_key) {
            return null;
        }
        
        // Using Gemini 2.0 Flash with image generation
        $api_url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash-exp-image-generation:generateContent?key=" . $this->gemini_api_key;
        
        $data = [
            "contents" => [
                [
                    "parts" => [
                        ["text" => "Generate an image: " . $prompt]
                    ]
                ]
            ],
            "generationConfig" => [
                "responseModalities" => ["TEXT", "IMAGE"]
            ]
        ];
        
        $ch = curl_init($api_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($http_code !== 200) {
            $err_data = json_decode($response, true);
            $error_message = $err_data['error']['message'] ?? 'Unknown error';
            
            if (($http_code === 429 || strpos($error_message, 'quota') !== false || strpos($error_message, 'limit') !== false) && $retry_count < 3) {
                $wait_time = pow(2, $retry_count) + rand(1, 3);
                error_log("Gemini Image API Quota/Rate Limit hit. Retrying in {$wait_time}s...");
                sleep($wait_time);
                return $this->generateWithGemini($prompt, $retry_count + 1);
            }
            return null;
        }
        
        $result = json_decode($response, true);
        
        // Extract image from response
        if (isset($result['candidates'][0]['content']['parts'])) {
            foreach ($result['candidates'][0]['content']['parts'] as $part) {
                if (isset($part['inlineData'])) {
                    $image_data = base64_decode($part['inlineData']['data']);
                    $filename = 'gen_' . uniqid() . '.png';
                    $filepath = $this->upload_dir . $filename;
                    
                    file_put_contents($filepath, $image_data);
                    return 'uploads/generated/' . $filename;
                }
            }
        }
        
        return null;
    }
    
    /**
     * Generate image using Stability AI
     */
    private function generateWithStability($prompt, $size = '1024x1024') {
        if (!$this->stability_api_key) {
            return null;
        }
        
        $dimensions = explode('x', $size);
        $width = (int)$dimensions[0];
        $height = (int)$dimensions[1];
        
        $api_url = "https://api.stability.ai/v1/generation/stable-diffusion-xl-1024-v1-0/text-to-image";
        
        $data = [
            "text_prompts" => [
                ["text" => $prompt, "weight" => 1]
            ],
            "cfg_scale" => 7,
            "height" => min($height, 1024),
            "width" => min($width, 1024),
            "samples" => 1,
            "steps" => 30
        ];
        
        $ch = curl_init($api_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Accept: application/json',
            'Authorization: Bearer ' . $this->stability_api_key
        ]);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 120);
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($http_code !== 200) {
            return null;
        }
        
        $result = json_decode($response, true);
        
        if (isset($result['artifacts'][0]['base64'])) {
            $image_data = base64_decode($result['artifacts'][0]['base64']);
            $filename = 'stability_' . uniqid() . '.png';
            $filepath = $this->upload_dir . $filename;
            
            file_put_contents($filepath, $image_data);
            return 'uploads/generated/' . $filename;
        }
        
        return null;
    }
    
    /**
     * Get high-quality image from Unsplash
     */
    private function getUnsplashImage($prompt) {
        // Extract keywords from prompt
        $keywords = $this->extractKeywords($prompt);
        $query = urlencode(implode(' ', array_slice($keywords, 0, 3)));
        
        // Use Unsplash Source API for random relevant images
        $url = "https://source.unsplash.com/1600x900/?{$query}";
        
        // Download and save locally
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        
        $image_data = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $final_url = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
        curl_close($ch);
        
        if ($http_code === 200 && strlen($image_data) > 1000) {
            $filename = 'unsplash_' . uniqid() . '.jpg';
            $filepath = $this->upload_dir . $filename;
            
            file_put_contents($filepath, $image_data);
            return 'uploads/generated/' . $filename;
        }
        
        // Return direct Unsplash URL as fallback
        return "https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1600&q=80";
    }
    
    /**
     * Extract keywords from prompt
     */
    private function extractKeywords($prompt) {
        $stop_words = ['a', 'an', 'the', 'is', 'are', 'was', 'were', 'for', 'and', 'with', 'that', 'this'];
        $words = preg_split('/\s+/', strtolower($prompt));
        $keywords = array_filter($words, fn($w) => strlen($w) > 3 && !in_array($w, $stop_words));
        return array_values($keywords);
    }
    
    /**
     * Generate placeholder image with text
     */
    private function generatePlaceholder($prompt, $size) {
        $dimensions = explode('x', $size);
        $width = (int)$dimensions[0];
        $height = (int)$dimensions[1];
        
        $keywords = $this->extractKeywords($prompt);
        $text = urlencode(implode(' ', array_slice($keywords, 0, 2)));
        
        return "https://via.placeholder.com/{$width}x{$height}/1a1a2e/6366f1?text=" . $text;
    }
    
    /**
     * Get default image based on style
     */
    private function getDefaultImage($style) {
        $defaults = [
            'tech' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1600',
            'creative' => 'https://images.unsplash.com/photo-1558655146-9f40138edfeb?auto=format&fit=crop&w=1600',
            'corporate' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1600',
            'modern' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1600',
            'minimal' => 'https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?auto=format&fit=crop&w=1600'
        ];
        
        return $defaults[$style] ?? $defaults['modern'];
    }
    
    /**
     * Generate all portfolio images
     */
    public function generatePortfolioImages($portfolio_content) {
        $images = [];
        
        // Hero background
        if (isset($portfolio_content['hero']['background_image_prompt'])) {
            $images['hero_bg'] = $this->generateImage(
                $portfolio_content['hero']['background_image_prompt'],
                'abstract'
            );
        }
        
        // Profile image
        if (isset($portfolio_content['about']['profile_image_prompt'])) {
            $images['profile'] = $this->generateImage(
                $portfolio_content['about']['profile_image_prompt'],
                'modern'
            );
        }
        
        // Project images
        if (isset($portfolio_content['projects'])) {
            $images['projects'] = [];
            foreach ($portfolio_content['projects'] as $index => $project) {
                if (isset($project['image_prompt'])) {
                    $images['projects'][$index] = $this->generateImage(
                        $project['image_prompt'],
                        'tech',
                        '800x600'
                    );
                }
            }
        }
        
        return $images;
    }
    
    /**
     * Generate image for specific section
     */
    public function generateSectionImage($section_type, $context) {
        $prompts = [
            'hero' => "Professional hero background for {$context['profession']}, abstract geometric patterns, gradient colors",
            'about' => "Professional workspace photo, modern office, {$context['industry']} industry",
            'project' => "Project mockup, {$context['type']}, on modern devices, clean presentation",
            'testimonial' => "Professional headshot placeholder, abstract avatar",
            'contact' => "Modern contact concept, communication, connectivity"
        ];
        
        $prompt = $prompts[$section_type] ?? $prompts['hero'];
        return $this->generateImage($prompt);
    }
}
