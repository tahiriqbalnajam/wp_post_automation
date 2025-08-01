<?php

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class AIPostAutomation_AIProviders {
    
    private $settings;
    
    public function __construct() {
        $this->load_settings();
    }
    
    private function load_settings() {
        $this->settings = array(
            'openai_api_key' => get_option('ai_post_automation_openai_api_key', ''),
            'gemini_api_key' => get_option('ai_post_automation_gemini_api_key', ''),
            'claude_api_key' => get_option('ai_post_automation_claude_api_key', ''),
            'deepseek_api_key' => get_option('ai_post_automation_deepseek_api_key', ''),
        );
    }
    
    public function generate_content($topic, $provider, $content_type = 'post') {
        switch ($provider) {
            case 'openai':
                return $this->generate_with_openai($topic, $content_type);
            case 'gemini':
                return $this->generate_with_gemini($topic, $content_type);
            case 'claude':
                return $this->generate_with_claude($topic, $content_type);
            case 'deepseek':
                return $this->generate_with_deepseek($topic, $content_type);
            default:
                return array('error' => __('Invalid AI provider selected', 'ai-post-automation'));
        }
    }
    
    private function generate_with_openai($topic, $content_type) {
        $api_key = $this->settings['openai_api_key'];
        
        if (empty($api_key)) {
            return array('error' => __('OpenAI API key not configured', 'ai-post-automation'));
        }
        
        $prompt = $this->build_prompt($topic, $content_type);
        
        $body = array(
            'model' => 'gpt-3.5-turbo',
            'messages' => array(
                array(
                    'role' => 'user',
                    'content' => $prompt
                )
            ),
            'max_tokens' => 2000,
            'temperature' => 0.7
        );
        
        $response = wp_remote_post('https://api.openai.com/v1/chat/completions', array(
            'headers' => array(
                'Authorization' => 'Bearer ' . $api_key,
                'Content-Type' => 'application/json',
            ),
            'body' => json_encode($body),
            'timeout' => 60
        ));
        
        if (is_wp_error($response)) {
            return array('error' => $response->get_error_message());
        }
        
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);
        
        if (isset($data['choices'][0]['message']['content'])) {
            return $this->parse_ai_response($data['choices'][0]['message']['content']);
        }
        
        return array('error' => __('Failed to generate content with OpenAI', 'ai-post-automation'));
    }
    
    private function generate_with_gemini($topic, $content_type) {
        $api_key = $this->settings['gemini_api_key'];
        
        if (empty($api_key)) {
            return array('error' => __('Gemini API key not configured', 'ai-post-automation'));
        }
        
        $prompt = $this->build_prompt($topic, $content_type);
        
        $body = array(
            'contents' => array(
                array(
                    'parts' => array(
                        array('text' => $prompt)
                    )
                )
            ),
            'generationConfig' => array(
                'temperature' => 0.7,
                'maxOutputTokens' => 2000
            )
        );
        
        $response = wp_remote_post('https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent?key=' . $api_key, array(
            'headers' => array(
                'Content-Type' => 'application/json',
            ),
            'body' => json_encode($body),
            'timeout' => 60
        ));
        
        if (is_wp_error($response)) {
            return array('error' => $response->get_error_message());
        }
        
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);
        
        if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
            return $this->parse_ai_response($data['candidates'][0]['content']['parts'][0]['text']);
        }
        
        return array('error' => __('Failed to generate content with Gemini', 'ai-post-automation'));
    }
    
    private function generate_with_claude($topic, $content_type) {
        $api_key = $this->settings['claude_api_key'];
        
        if (empty($api_key)) {
            return array('error' => __('Claude API key not configured', 'ai-post-automation'));
        }
        
        $prompt = $this->build_prompt($topic, $content_type);
        
        $body = array(
            'model' => 'claude-3-haiku-20240307',
            'max_tokens' => 2000,
            'messages' => array(
                array(
                    'role' => 'user',
                    'content' => $prompt
                )
            )
        );
        
        $response = wp_remote_post('https://api.anthropic.com/v1/messages', array(
            'headers' => array(
                'x-api-key' => $api_key,
                'Content-Type' => 'application/json',
                'anthropic-version' => '2023-06-01'
            ),
            'body' => json_encode($body),
            'timeout' => 60
        ));
        
        if (is_wp_error($response)) {
            return array('error' => $response->get_error_message());
        }
        
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);
        
        if (isset($data['content'][0]['text'])) {
            return $this->parse_ai_response($data['content'][0]['text']);
        }
        
        return array('error' => __('Failed to generate content with Claude', 'ai-post-automation'));
    }
    
    private function generate_with_deepseek($topic, $content_type) {
        $api_key = $this->settings['deepseek_api_key'];
        
        if (empty($api_key)) {
            return array('error' => __('DeepSeek API key not configured', 'ai-post-automation'));
        }
        
        $prompt = $this->build_prompt($topic, $content_type);
        
        $body = array(
            'model' => 'deepseek-chat',
            'messages' => array(
                array(
                    'role' => 'user',
                    'content' => $prompt
                )
            ),
            'max_tokens' => 2000,
            'temperature' => 0.7
        );
        
        $response = wp_remote_post('https://api.deepseek.com/v1/chat/completions', array(
            'headers' => array(
                'Authorization' => 'Bearer ' . $api_key,
                'Content-Type' => 'application/json',
            ),
            'body' => json_encode($body),
            'timeout' => 60
        ));
        
        if (is_wp_error($response)) {
            return array('error' => $response->get_error_message());
        }
        
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);
        
        if (isset($data['choices'][0]['message']['content'])) {
            return $this->parse_ai_response($data['choices'][0]['message']['content']);
        }
        
        return array('error' => __('Failed to generate content with DeepSeek', 'ai-post-automation'));
    }
    
    private function build_prompt($topic, $content_type) {
        $prompt = "Create a comprehensive WordPress blog post about: {$topic}\n\n";
        $prompt .= "Please structure your response in the following JSON format:\n";
        $prompt .= "{\n";
        $prompt .= '  "title": "Post title",'."\n";
        $prompt .= '  "content": "Full blog post content in HTML format",'."\n";
        $prompt .= '  "excerpt": "Short description/excerpt",'."\n";
        $prompt .= '  "keywords": ["keyword1", "keyword2", "keyword3"],'."\n";
        $prompt .= '  "meta_description": "SEO meta description (150-160 characters)",'."\n";
        $prompt .= '  "tags": ["tag1", "tag2", "tag3"]'."\n";
        $prompt .= "}\n\n";
        $prompt .= "Requirements:\n";
        $prompt .= "- Make the content engaging and informative\n";
        $prompt .= "- Include proper HTML formatting with headings, paragraphs, and lists\n";
        $prompt .= "- Optimize for SEO with relevant keywords\n";
        $prompt .= "- Keep the meta description under 160 characters\n";
        $prompt .= "- Provide 5-7 relevant keywords\n";
        $prompt .= "- Include 3-5 relevant tags\n";
        $prompt .= "- Make the content at least 800 words long\n";
        
        return $prompt;
    }
    
    private function parse_ai_response($response) {
        // Try to extract JSON from the response
        $json_start = strpos($response, '{');
        $json_end = strrpos($response, '}');
        
        if ($json_start !== false && $json_end !== false) {
            $json_string = substr($response, $json_start, $json_end - $json_start + 1);
            $parsed = json_decode($json_string, true);
            
            if (json_last_error() === JSON_ERROR_NONE) {
                return $parsed;
            }
        }
        
        // Fallback: parse manually if JSON parsing fails
        return array(
            'title' => $this->extract_field($response, 'title'),
            'content' => $this->extract_field($response, 'content'),
            'excerpt' => $this->extract_field($response, 'excerpt'),
            'keywords' => explode(',', $this->extract_field($response, 'keywords')),
            'meta_description' => $this->extract_field($response, 'meta_description'),
            'tags' => explode(',', $this->extract_field($response, 'tags'))
        );
    }
    
    private function extract_field($text, $field) {
        $pattern = '/"' . $field . '"\s*:\s*"([^"]*)"|(^|\n)' . ucfirst($field) . ':\s*(.*)(\n|$)/i';
        if (preg_match($pattern, $text, $matches)) {
            return !empty($matches[1]) ? $matches[1] : trim($matches[3]);
        }
        return '';
    }
}
