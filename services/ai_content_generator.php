<?php
/**
 * AI Content Generator Service
 * Generates portfolio content from various inputs using Gemini AI
 */

class AIContentGenerator {
    private $pdo;
    private $api_key;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->loadApiKey();
    }
    
    private function loadApiKey() {
        $stmt = $this->pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = 'gemini_api_key'");
        $stmt->execute();
        $this->api_key = trim($stmt->fetchColumn() ?: '');
    }
    
    /**
     * Generate complete portfolio content from user input
     */
    public function generatePortfolioContent($input_data) {
        $prompt = $this->buildContentPrompt($input_data);
        $response = $this->callGeminiAPI($prompt);
        
        return $this->parseAIResponse($response);
    }
    
    /**
     * Build comprehensive prompt for portfolio generation
     */
    private function buildContentPrompt($data) {
        $user_name = $data['name'] ?? 'Professional';
        $portfolio_name = $data['portfolio_name'] ?? $user_name;
        $email = $data['email'] ?? '';
        $phone = $data['phone'] ?? '';
        $whatsapp = $data['whatsapp'] ?? '';
        $phone_call = $data['phone_call'] ?? '';
        $location = $data['location'] ?? '';
        $skills = $data['skills'] ?? '';
        $services = $data['services'] ?? '';
        $bio = $data['bio'] ?? '';
        $document_text = $data['document_text'] ?? '';
        $scraped_content = $data['scraped_content'] ?? '';
        $links = $data['links'] ?? [];
        $extra_info = $data['extra_info'] ?? '';
        $logo_url = $data['logo_url'] ?? '';
        
        $combined_input = "
USER NAME: $user_name
PORTFOLIO WEBSITE NAME: $portfolio_name
USER EMAIL: $email
USER PHONE (General): $phone
USER WHATSAPP: $whatsapp
USER CALL NUMBER: $phone_call
USER LOCATION: $location
USER SKILLS (Provided): $skills
USER SERVICES (Provided): $services
USER BIO: $bio
ADDITIONAL INFO: $extra_info
LOGO URL: $logo_url

RAW DATA FROM RESUME/DOCUMENTS:
$document_text

SCRAPED DATA FROM WEB/SOCIAL:
$scraped_content

SOCIAL LINKS:
" . implode("\n", array_map(fn($k, $v) => "- $k: $v", array_keys($links), $links));

        return <<<PROMPT
You are a high-end personal brand strategist and copywriter. Your task is to transform the provided raw data into a COMPLETE, sophisticated, and marketing-focused portfolio website.

CORE TASKS:
1. Analyze all provided data (Bio, Resume, Scraped content, Social links).
2. Extract professional strengths, experience, tools, and achievements.
3. Infer missing skills from the resume or profession if not explicitly provided.
4. Generate strong marketing-focused portfolio content that sells the user's expertise.
5. Rewrite everything in a confident, modern, and professional tone.
6. Keep all content realistic and professional.
7. If projects are not provided, generate 6 realistic sample project descriptions based on the user's profession.
8. If services are missing, suggest 4 professional services based on the user's skills and profession.
9. Never mention that information was missing or that content was generated.

INTELLIGENT GENERATION RULES:
- Use "$portfolio_name" as the brand name/site name.
- If a field is empty, intelligently generate professional content based on the available data.
- If multiple sources are provided (resume, GitHub, LinkedIn, bio), combine them seamlessly.
- If only one source is provided, extract maximum possible information from it.
- If minimal information is provided, create a professional but realistic portfolio structure.

REQUIRED JSON STRUCTURE:
{
    "meta": {
        "name": "$user_name",
        "portfolio_name": "$portfolio_name",
        "tagline": "Compelling professional tagline",
        "email": "$email",
        "location": "$location",
        "logo_url": "$logo_url"
    },
    "hero": {
        "headline": "Impactful H1 headline",
        "subheadline": "Supporting H2 description",
        "cta_primary": "View Projects",
        "cta_secondary": "Contact Me",
        "background_image_prompt": "A high-quality, cinematic, professional background image related to $portfolio_name and the user's profession. Mention style (e.g. minimalist, futuristic, artistic) and mood."
    },
    "about": {
        "title": "My Story",
        "intro": "Short punchy intro",
        "full_bio": "Detailed 3-paragraph biography highlighting strengths and experience",
        "highlights_text": "Key professional achievements",
        "profile_image_prompt": "Professional portrait of a $user_name in a modern setting, high detail, studio lighting."
    },
    "skills": {
        "title": "Core Expertise",
        "categories": [
            {"name": "Technical Skills", "items": ["Skill 1", "Skill 2"]}
        ]
    },
    "services": [
        {"icon": "zap", "title": "Service Name", "description": "Compelling service description"}
    ],
    "projects": [
        {
            "title": "Project Name",
            "category": "Category",
            "description": "2-3 sentence impact statement of what was achieved",
            "technologies": ["Tech 1", "Tech 2"],
            "image_prompt": "Visual description"
        }
    ],
    "testimonials": [
        {"quote": "Compelling professional quote", "author": "Name", "role": "Title", "company": "Organization"}
    ],
    "contact": {
        "title": "Get in Touch",
        "subtitle": "Available for new opportunities",
        "methods": [
            {"type": "email", "value": "$email"},
            {"type": "whatsapp", "value": "$whatsapp"},
            {"type": "phone", "value": "$phone_call"}
        ],
        "social_links": {"github": "url", "linkedin": "url", "twitter": "url"}
    },
    "color_scheme": {
        "primary": "#hex", "secondary": "#hex", "accent": "#hex"
    }
}

Return ONLY the JSON. No markdown, no preamble.
PROMPT;
    }
    
    /**
     * Call Gemini API with retry logic and model fallback
     */
    private function callGeminiAPI($prompt, $retry_count = 0) {
        if (!$this->api_key) {
            throw new Exception('API Key not configured');
        }

        $models = [
            'gemini-flash-latest',
            'gemini-2.5-flash',
            'gemini-2.0-flash',
            'gemini-pro-latest'
        ];

        // Use the model based on retry count or fallback logic
        $model_index = min(floor($retry_count / 2), count($models) - 1);
        $current_model = $models[$model_index];
        
        $api_url = "https://generativelanguage.googleapis.com/v1beta/models/{$current_model}:generateContent?key=" . $this->api_key;
        
        $data = [
            "contents" => [
                ["parts" => [["text" => $prompt]]]
            ],
            "generationConfig" => [
                "temperature" => 0.7,
                "maxOutputTokens" => 8192
            ]
        ];
        
        $ch = curl_init($api_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        
        $response = curl_exec($ch);
        $error = curl_error($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($error) {
            if ($retry_count < 3) {
                sleep(pow(2, $retry_count));
                return $this->callGeminiAPI($prompt, $retry_count + 1);
            }
            throw new Exception('API Connection Error: ' . $error);
        }
        
        if ($http_code !== 200) {
            $err_data = json_decode($response, true);
            $error_message = $err_data['error']['message'] ?? 'Unknown error';
            
            // Handle Rate Limiting (429) or Quota Issues
            if ($http_code === 429 || strpos($error_message, 'quota') !== false || strpos($error_message, 'limit') !== false) {
                if ($retry_count < 5) {
                    // Exponential backoff
                    $wait_time = pow(2, $retry_count) + rand(1, 3);
                    error_log("Gemini API Quota/Rate Limit hit. Retrying in {$wait_time}s... (Attempt " . ($retry_count + 1) . ")");
                    sleep($wait_time);
                    return $this->callGeminiAPI($prompt, $retry_count + 1);
                }
            }
            
            throw new Exception('API Error (' . $http_code . '): ' . $error_message);
        }
        
        return $response;
    }
    
    /**
     * Parse AI response and extract JSON
     */
    private function parseAIResponse($response) {
        // Check if response is valid
        if (empty($response)) {
            throw new Exception('Empty response from AI API');
        }
        
        $res_data = json_decode($response, true);
        
        // Check for API errors
        if (isset($res_data['error'])) {
            throw new Exception('API Error: ' . ($res_data['error']['message'] ?? 'Unknown error'));
        }
        
        $ai_text = $res_data['candidates'][0]['content']['parts'][0]['text'] ?? '';
        
        if (empty($ai_text)) {
            throw new Exception('No text content in AI response');
        }
        
        // Clean and extract JSON - remove markdown code blocks
        $ai_text = preg_replace('/```json\s*/i', '', $ai_text);
        $ai_text = preg_replace('/```\s*/', '', $ai_text);
        
        // Remove any HTML tags that might have slipped in
        $ai_text = preg_replace('/<br\s*\/?>/i', ' ', $ai_text);
        $ai_text = strip_tags($ai_text);
        
        // Trim whitespace
        $ai_text = trim($ai_text);
        
        // Try to find and parse JSON object
        if (preg_match('/\{[^{}]*(?:\{[^{}]*\}[^{}]*)*\}/s', $ai_text, $matches)) {
            // Clean potential issues in the JSON
            $json_str = $matches[0];
            
            // Fix common JSON issues
            $json_str = preg_replace('/,\s*}/', '}', $json_str); // Remove trailing commas
            $json_str = preg_replace('/,\s*]/', ']', $json_str); // Remove trailing commas in arrays
            
            $json = json_decode($json_str, true);
            
            if ($json !== null) {
                return $json;
            }
            
            // Try more aggressive JSON extraction
            $json = json_decode($ai_text, true);
            if ($json !== null) {
                return $json;
            }
        }
        
        // If all else fails, return a basic structure
        error_log('AI Response parsing failed. Raw text: ' . substr($ai_text, 0, 500));
        throw new Exception('Failed to parse AI response as JSON. The AI may have returned invalid content.');
    }
    
    /**
     * Generate section-specific content
     */
    public function generateSection($section_type, $context) {
        $prompts = [
            'hero' => "Generate an impactful hero section for: {$context['profession']}",
            'about' => "Write a professional about section for: {$context['bio']}",
            'projects' => "Create project showcases for a {$context['profession']} portfolio"
        ];
        
        $prompt = $prompts[$section_type] ?? "Generate {$section_type} content";
        return $this->callGeminiAPI($prompt);
    }
    
    /**
     * Enhance existing content
     */
    public function enhanceContent($content, $style = 'professional') {
        $prompt = "Enhance and professionalize this content while maintaining accuracy. Style: $style\n\nContent: $content";
        $response = $this->callGeminiAPI($prompt);
        return $this->parseAIResponse($response);
    }
}
