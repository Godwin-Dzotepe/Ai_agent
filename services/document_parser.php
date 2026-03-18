<?php
/**
 * Document Parser Service
 * Extracts text content from various document formats (PDF, DOCX, TXT, etc.)
 */

class DocumentParser {
    private $upload_dir;
    private $allowed_types;
    private $max_size;
    
    public function __construct() {
        $this->upload_dir = __DIR__ . '/../uploads/documents/';
        $this->allowed_types = [
            'application/pdf' => 'pdf',
            'application/msword' => 'doc',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
            'text/plain' => 'txt',
            'text/html' => 'html',
            'application/rtf' => 'rtf'
        ];
        $this->max_size = 10 * 1024 * 1024; // 10MB
        
        if (!is_dir($this->upload_dir)) {
            mkdir($this->upload_dir, 0755, true);
        }
    }
    
    /**
     * Parse uploaded file and extract text
     */
    public function parseFile($file) {
        if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            throw new Exception('Invalid file upload');
        }
        
        if ($file['size'] > $this->max_size) {
            throw new Exception('File too large. Maximum size is 10MB');
        }
        
        $mime_type = mime_content_type($file['tmp_name']);
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        // Save file temporarily
        $temp_path = $this->upload_dir . 'temp_' . uniqid() . '.' . $extension;
        move_uploaded_file($file['tmp_name'], $temp_path);
        
        try {
            $text = $this->extractText($temp_path, $extension);
            @unlink($temp_path); // Clean up
            return $this->cleanText($text);
        } catch (Exception $e) {
            @unlink($temp_path);
            throw $e;
        }
    }
    
    /**
     * Parse file from path
     */
    public function parseFromPath($filepath) {
        if (!file_exists($filepath)) {
            throw new Exception('File not found');
        }
        
        $extension = strtolower(pathinfo($filepath, PATHINFO_EXTENSION));
        $text = $this->extractText($filepath, $extension);
        return $this->cleanText($text);
    }
    
    /**
     * Extract text based on file type
     */
    private function extractText($filepath, $extension) {
        switch ($extension) {
            case 'txt':
                return file_get_contents($filepath);
                
            case 'pdf':
                return $this->extractFromPDF($filepath);
                
            case 'docx':
                return $this->extractFromDOCX($filepath);
                
            case 'doc':
                return $this->extractFromDOC($filepath);
                
            case 'html':
            case 'htm':
                return $this->extractFromHTML($filepath);
                
            case 'rtf':
                return $this->extractFromRTF($filepath);
                
            default:
                // Try plain text as fallback
                $content = file_get_contents($filepath);
                if (mb_check_encoding($content, 'UTF-8')) {
                    return $content;
                }
                throw new Exception('Unsupported file format: ' . $extension);
        }
    }
    
    /**
     * Extract text from PDF
     */
    private function extractFromPDF($filepath) {
        // Method 1: Try using pdftotext if available (Poppler utils)
        if ($this->commandExists('pdftotext')) {
            $output_file = tempnam(sys_get_temp_dir(), 'pdf_');
            exec("pdftotext -layout \"$filepath\" \"$output_file\" 2>&1", $output, $return_var);
            
            if ($return_var === 0 && file_exists($output_file)) {
                $text = file_get_contents($output_file);
                @unlink($output_file);
                if (!empty(trim($text))) {
                    return $text;
                }
            }
        }
        
        // Method 2: Basic PHP-based PDF text extraction
        return $this->extractPDFBasic($filepath);
    }
    
    /**
     * Basic PDF text extraction (works for simple PDFs)
     */
    private function extractPDFBasic($filepath) {
        $content = file_get_contents($filepath);
        $text = '';
        
        // Extract text from stream objects
        if (preg_match_all('/stream(.+?)endstream/s', $content, $matches)) {
            foreach ($matches[1] as $stream) {
                // Try to decompress if zlib compressed
                $decompressed = @gzuncompress(trim($stream));
                if ($decompressed !== false) {
                    $stream = $decompressed;
                }
                
                // Extract text between parentheses (PDF text objects)
                if (preg_match_all('/\(([^)]+)\)/', $stream, $text_matches)) {
                    $text .= implode(' ', $text_matches[1]) . "\n";
                }
                
                // Extract text with Tj/TJ operators
                if (preg_match_all('/\[([^\]]+)\]\s*TJ/', $stream, $tj_matches)) {
                    foreach ($tj_matches[1] as $tj) {
                        if (preg_match_all('/\(([^)]+)\)/', $tj, $tj_text)) {
                            $text .= implode('', $tj_text[1]) . ' ';
                        }
                    }
                }
            }
        }
        
        // Clean up escape sequences
        $text = str_replace(['\\n', '\\r', '\\t'], ["\n", '', "\t"], $text);
        $text = preg_replace('/\\\\(\d{3})/', '', $text);
        
        if (empty(trim($text))) {
            // Return indication that it's an image-based PDF
            return "[PDF document detected - may contain scanned images. For best results, copy and paste text directly.]";
        }
        
        return $text;
    }
    
    /**
     * Extract text from DOCX
     */
    private function extractFromDOCX($filepath) {
        $text = '';
        
        $zip = new ZipArchive();
        if ($zip->open($filepath) === true) {
            // Extract main document content
            $content = $zip->getFromName('word/document.xml');
            $zip->close();
            
            if ($content !== false) {
                // Remove namespace prefixes for easier parsing
                $content = preg_replace('/xmlns[^=]*="[^"]*"/', '', $content);
                $content = preg_replace('/<w:/', '<w', $content);
                $content = preg_replace('/<\/w:/', '</w', $content);
                
                // Load XML
                $xml = @simplexml_load_string($content);
                
                if ($xml !== false) {
                    // Extract all text content
                    $text = $this->xmlToText($xml);
                } else {
                    // Fallback: regex extraction
                    preg_match_all('/<wt[^>]*>([^<]+)<\/wt>/i', $content, $matches);
                    $text = implode(' ', $matches[1]);
                }
            }
        }
        
        return $text;
    }
    
    /**
     * Convert XML node to text recursively
     */
    private function xmlToText($xml) {
        $text = '';
        
        foreach ($xml->children() as $child) {
            $name = $child->getName();
            
            if ($name === 't' || $name === 'wt') {
                $text .= (string)$child;
            } elseif ($name === 'p' || $name === 'wp') {
                $text .= $this->xmlToText($child) . "\n";
            } elseif ($name === 'tab') {
                $text .= "\t";
            } elseif ($name === 'br') {
                $text .= "\n";
            } else {
                $text .= $this->xmlToText($child);
            }
        }
        
        return $text;
    }
    
    /**
     * Extract text from DOC (legacy format)
     */
    private function extractFromDOC($filepath) {
        $content = file_get_contents($filepath);
        
        // DOC files contain text in a specific format
        // Try to extract readable ASCII text
        $text = '';
        
        // Remove null bytes and clean up
        $content = str_replace("\x00", '', $content);
        
        // Extract readable text portions
        if (preg_match_all('/[\x20-\x7E\x0A\x0D]{10,}/', $content, $matches)) {
            $text = implode("\n", $matches[0]);
        }
        
        return $text;
    }
    
    /**
     * Extract text from HTML
     */
    private function extractFromHTML($filepath) {
        $html = file_get_contents($filepath);
        
        // Remove script and style elements
        $html = preg_replace('/<script[^>]*>.*?<\/script>/is', '', $html);
        $html = preg_replace('/<style[^>]*>.*?<\/style>/is', '', $html);
        
        // Remove HTML tags
        $text = strip_tags($html);
        
        // Decode HTML entities
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        
        return $text;
    }
    
    /**
     * Extract text from RTF
     */
    private function extractFromRTF($filepath) {
        $content = file_get_contents($filepath);
        
        // Basic RTF to text conversion
        // Remove RTF header
        $content = preg_replace('/^\{\\\\rtf1.*?\\\\viewkind4/', '', $content);
        
        // Remove control words except line breaks
        $content = preg_replace('/\\\\par\s*/', "\n", $content);
        $content = preg_replace('/\\\\[a-z]+\d*\s?/', '', $content);
        
        // Remove braces
        $content = str_replace(['{', '}'], '', $content);
        
        // Fix escaped characters
        $content = preg_replace('/\\\\\'([0-9a-f]{2})/ie', "chr(hexdec('$1'))", $content);
        
        return $content;
    }
    
    /**
     * Clean extracted text
     */
    private function cleanText($text) {
        // Normalize line endings
        $text = str_replace(["\r\n", "\r"], "\n", $text);
        
        // Remove excessive whitespace
        $text = preg_replace('/[ \t]+/', ' ', $text);
        $text = preg_replace('/\n{3,}/', "\n\n", $text);
        
        // Trim lines
        $lines = explode("\n", $text);
        $lines = array_map('trim', $lines);
        $text = implode("\n", $lines);
        
        // Remove non-printable characters (except newlines and tabs)
        $text = preg_replace('/[^\P{C}\n\t]/u', '', $text);
        
        return trim($text);
    }
    
    /**
     * Check if a command line tool exists
     */
    private function commandExists($command) {
        $windows = strpos(PHP_OS, 'WIN') !== false;
        $check = $windows ? 'where' : 'which';
        
        exec("$check $command 2>&1", $output, $return_var);
        return $return_var === 0;
    }
    
    /**
     * Parse raw text input (user pasted content)
     */
    public function parseRawText($text) {
        return $this->cleanText($text);
    }
    
    /**
     * Extract structured data from resume text
     */
    public function extractResumeData($text) {
        $data = [
            'name' => '',
            'email' => '',
            'phone' => '',
            'linkedin' => '',
            'github' => '',
            'website' => '',
            'location' => '',
            'summary' => '',
            'skills' => [],
            'experience' => [],
            'education' => [],
            'raw_text' => $text
        ];
        
        // Extract email
        if (preg_match('/[\w\.\-]+@[\w\.\-]+\.\w+/', $text, $matches)) {
            $data['email'] = $matches[0];
        }
        
        // Extract phone
        if (preg_match('/(?:\+?1[-.\s]?)?(?:\(?\d{3}\)?[-.\s]?)?\d{3}[-.\s]?\d{4}/', $text, $matches)) {
            $data['phone'] = $matches[0];
        }
        
        // Extract LinkedIn URL
        if (preg_match('/(?:linkedin\.com\/in\/|linkedin:?\s*)([a-zA-Z0-9\-]+)/i', $text, $matches)) {
            $data['linkedin'] = 'https://linkedin.com/in/' . $matches[1];
        }
        
        // Extract GitHub URL
        if (preg_match('/(?:github\.com\/|github:?\s*)([a-zA-Z0-9\-]+)/i', $text, $matches)) {
            $data['github'] = 'https://github.com/' . $matches[1];
        }
        
        // Extract website
        if (preg_match('/(?:website|portfolio|web):?\s*(https?:\/\/[^\s]+)/i', $text, $matches)) {
            $data['website'] = $matches[1];
        }
        
        // Try to extract name (usually at the beginning, in larger font or standalone)
        $lines = explode("\n", trim($text));
        foreach ($lines as $line) {
            $line = trim($line);
            if (strlen($line) > 2 && strlen($line) < 50 && !preg_match('/[@\d]/', $line)) {
                // Likely a name if it's a short line without special characters
                if (preg_match('/^[A-Z][a-z]+(?:\s+[A-Z][a-z]+)+$/', $line)) {
                    $data['name'] = $line;
                    break;
                }
            }
        }
        
        return $data;
    }
}
