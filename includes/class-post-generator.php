<?php

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class AIPostAutomation_PostGenerator {
    
    private $ai_providers;
    private $database;
    
    public function __construct() {
        $this->ai_providers = new AIPostAutomation_AIProviders();
        $this->database = new AIPostAutomation_Database();
    }
    
    public function generate_post($topic, $ai_model) {
        try {
            // Generate content using AI
            $ai_response = $this->ai_providers->generate_content($topic, $ai_model);
            
            if (isset($ai_response['error'])) {
                return array(
                    'success' => false,
                    'message' => $ai_response['error']
                );
            }
            
            // Create WordPress post
            $post_data = array(
                'post_title' => sanitize_text_field($ai_response['title']),
                'post_content' => wp_kses_post($ai_response['content']),
                'post_excerpt' => sanitize_text_field($ai_response['excerpt']),
                'post_status' => 'draft',
                'post_type' => 'post',
                'meta_input' => array(
                    '_ai_generated' => true,
                    '_ai_model' => $ai_model,
                    '_ai_topic' => $topic,
                    '_yoast_wpseo_metadesc' => sanitize_text_field($ai_response['meta_description']),
                    '_yoast_wpseo_focuskw' => implode(', ', array_map('sanitize_text_field', $ai_response['keywords']))
                )
            );
            
            $post_id = wp_insert_post($post_data);
            
            if (is_wp_error($post_id)) {
                return array(
                    'success' => false,
                    'message' => $post_id->get_error_message()
                );
            }
            
            // Add tags
            if (!empty($ai_response['tags'])) {
                wp_set_post_tags($post_id, $ai_response['tags']);
            }
            
            // Add keywords as custom taxonomy or meta
            if (!empty($ai_response['keywords'])) {
                update_post_meta($post_id, '_ai_keywords', $ai_response['keywords']);
            }
            
            // Save topic to database
            $this->database->save_topic($topic, $ai_model, $post_id, 'completed');
            
            return array(
                'success' => true,
                'message' => __('Post generated successfully!', 'ai-post-automation'),
                'post_id' => $post_id,
                'post_title' => $ai_response['title'],
                'edit_link' => get_edit_post_link($post_id)
            );
            
        } catch (Exception $e) {
            // Save failed attempt to database
            $this->database->save_topic($topic, $ai_model, null, 'failed');
            
            return array(
                'success' => false,
                'message' => $e->getMessage()
            );
        }
    }
    
    public function bulk_generate_posts($topics, $ai_model) {
        $results = array();
        
        foreach ($topics as $topic) {
            $result = $this->generate_post($topic, $ai_model);
            $results[] = array(
                'topic' => $topic,
                'result' => $result
            );
            
            // Add delay between requests to avoid rate limiting
            sleep(2);
        }
        
        return $results;
    }
    
    public function schedule_post_generation($topic, $ai_model, $schedule_time) {
        // Save scheduled topic to database
        $topic_id = $this->database->save_topic($topic, $ai_model, null, 'scheduled');
        
        // Schedule WordPress cron job
        wp_schedule_single_event($schedule_time, 'ai_post_automation_generate_scheduled_post', array($topic_id));
        
        return $topic_id;
    }
    
    public function generate_scheduled_post($topic_id) {
        $topic_data = $this->database->get_topic($topic_id);
        
        if (!$topic_data) {
            return false;
        }
        
        $result = $this->generate_post($topic_data['topic'], $topic_data['ai_model']);
        
        if ($result['success']) {
            $this->database->update_topic_status($topic_id, 'completed', $result['post_id']);
        } else {
            $this->database->update_topic_status($topic_id, 'failed');
        }
        
        return $result;
    }
    
    public function get_generated_posts($limit = 20, $offset = 0) {
        return $this->database->get_topics($limit, $offset);
    }
    
    public function get_post_statistics() {
        return $this->database->get_topic_statistics();
    }
}
