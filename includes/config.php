<?php

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Plugin configuration and helper functions
 */

// Plugin information
define('AI_POST_AUTOMATION_PLUGIN_NAME', 'AI Post Automation');
define('AI_POST_AUTOMATION_PLUGIN_SLUG', 'ai-post-automation');
define('AI_POST_AUTOMATION_TEXT_DOMAIN', 'ai-post-automation');

// Database table name
global $wpdb;
define('AI_POST_AUTOMATION_TABLE_TOPICS', $wpdb->prefix . 'ai_post_automation_topics');

// Default settings function
function ai_post_automation_get_default_settings() {
    return array(
        'openai_api_key' => '',
        'gemini_api_key' => '',
        'claude_api_key' => '',
        'deepseek_api_key' => '',
        'default_post_status' => 'draft',
        'max_bulk_posts' => 50,
        'rate_limit_delay' => 2,
        'default_ai_model' => 'openai'
    );
}

/**
 * Helper function to get plugin option
 */
function ai_post_automation_get_option($option_name, $default = '') {
    return get_option('ai_post_automation_' . $option_name, $default);
}

/**
 * Helper function to update plugin option
 */
function ai_post_automation_update_option($option_name, $value) {
    return update_option('ai_post_automation_' . $option_name, $value);
}

/**
 * Helper function to delete plugin option
 */
function ai_post_automation_delete_option($option_name) {
    return delete_option('ai_post_automation_' . $option_name);
}

/**
 * Get all supported AI models
 */
function ai_post_automation_get_ai_models() {
    return array(
        'openai' => array(
            'name' => __('OpenAI (GPT-3.5 Turbo)', 'ai-post-automation'),
            'endpoint' => 'https://api.openai.com/v1/chat/completions',
            'model' => 'gpt-3.5-turbo',
            'requires_key' => true
        ),
        'gemini' => array(
            'name' => __('Google Gemini Pro', 'ai-post-automation'),
            'endpoint' => 'https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent',
            'model' => 'gemini-pro',
            'requires_key' => true
        ),
        'claude' => array(
            'name' => __('Anthropic Claude', 'ai-post-automation'),
            'endpoint' => 'https://api.anthropic.com/v1/messages',
            'model' => 'claude-3-haiku-20240307',
            'requires_key' => true
        ),
        'deepseek' => array(
            'name' => __('DeepSeek Chat', 'ai-post-automation'),
            'endpoint' => 'https://api.deepseek.com/v1/chat/completions',
            'model' => 'deepseek-chat',
            'requires_key' => true
        )
    );
}

/**
 * Check if an AI model is configured
 */
function ai_post_automation_is_model_configured($model) {
    $api_key = ai_post_automation_get_option($model . '_api_key');
    return !empty($api_key);
}

/**
 * Get configured AI models
 */
function ai_post_automation_get_configured_models() {
    $all_models = ai_post_automation_get_ai_models();
    $configured = array();
    
    foreach ($all_models as $key => $model) {
        if (ai_post_automation_is_model_configured($key)) {
            $configured[$key] = $model;
        }
    }
    
    return $configured;
}

/**
 * Sanitize and validate topic input
 */
function ai_post_automation_sanitize_topic($topic) {
    $topic = sanitize_textarea_field($topic);
    $topic = trim($topic);
    
    // Remove excessive whitespace
    $topic = preg_replace('/\s+/', ' ', $topic);
    
    // Limit length
    if (strlen($topic) > 500) {
        $topic = substr($topic, 0, 500) . '...';
    }
    
    return $topic;
}

/**
 * Log plugin activities
 */
function ai_post_automation_log($message, $level = 'info') {
    if (defined('WP_DEBUG') && WP_DEBUG) {
        error_log('[AI Post Automation] ' . strtoupper($level) . ': ' . $message);
    }
}

/**
 * Get plugin templates directory
 */
function ai_post_automation_get_templates_dir() {
    return AI_POST_AUTOMATION_PLUGIN_DIR . 'templates/';
}

/**
 * Load a template file
 */
function ai_post_automation_load_template($template_name, $vars = array()) {
    $template_path = ai_post_automation_get_templates_dir() . $template_name . '.php';
    
    if (file_exists($template_path)) {
        extract($vars);
        include $template_path;
    }
}

/**
 * Format post content for WordPress
 */
function ai_post_automation_format_content($content) {
    // Convert line breaks to paragraphs
    $content = wpautop($content);
    
    // Clean up any extra spacing
    $content = preg_replace('/\n\s*\n/', "\n\n", $content);
    
    // Ensure proper paragraph tags
    if (strpos($content, '<p>') === false) {
        $content = '<p>' . str_replace("\n\n", '</p><p>', $content) . '</p>';
    }
    
    return $content;
}

/**
 * Get the next scheduled cron job
 */
function ai_post_automation_get_next_scheduled_job() {
    return wp_next_scheduled('ai_post_automation_generate_scheduled_post');
}

/**
 * Format file size
 */
function ai_post_automation_format_bytes($bytes, $precision = 2) {
    $units = array('B', 'KB', 'MB', 'GB', 'TB');
    
    for ($i = 0; $bytes > 1024; $i++) {
        $bytes /= 1024;
    }
    
    return round($bytes, $precision) . ' ' . $units[$i];
}

/**
 * Check if the current user can manage AI posts
 */
function ai_post_automation_current_user_can_manage() {
    return current_user_can('manage_options') || current_user_can('edit_posts');
}

/**
 * Get plugin version
 */
function ai_post_automation_get_version() {
    return AI_POST_AUTOMATION_VERSION;
}

/**
 * Check for plugin updates
 */
function ai_post_automation_check_updates() {
    $current_version = ai_post_automation_get_version();
    $stored_version = ai_post_automation_get_option('plugin_version');
    
    if (version_compare($current_version, $stored_version, '>')) {
        // Plugin was updated
        ai_post_automation_update_option('plugin_version', $current_version);
        
        // Run any update routines
        ai_post_automation_run_updates($stored_version, $current_version);
    }
}

/**
 * Run update routines
 */
function ai_post_automation_run_updates($from_version, $to_version) {
    // Future update routines can be added here
    ai_post_automation_log("Plugin updated from {$from_version} to {$to_version}");
}

/**
 * Clean up plugin data on uninstall
 */
function ai_post_automation_uninstall_cleanup() {
    global $wpdb;
    
    // Remove options
    $options = array(
        'openai_api_key',
        'gemini_api_key',
        'claude_api_key',
        'deepseek_api_key',
        'plugin_version'
    );
    
    foreach ($options as $option) {
        ai_post_automation_delete_option($option);
    }
    
    // Remove database table
    $table_name = AI_POST_AUTOMATION_TABLE_TOPICS;
    $wpdb->query("DROP TABLE IF EXISTS {$table_name}");
    
    // Clear scheduled events
    wp_clear_scheduled_hook('ai_post_automation_generate_scheduled_post');
    
    ai_post_automation_log('Plugin data cleaned up on uninstall');
}
