<?php

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Plugin activation hook
 */
function ai_post_automation_activate() {
    // Create database tables
    $database = new AIPostAutomation_Database();
    $database->create_tables();
    
    // Set default options
    $default_settings = array(
        'plugin_version' => AI_POST_AUTOMATION_VERSION,
        'default_post_status' => 'draft',
        'max_bulk_posts' => 50,
        'rate_limit_delay' => 2,
        'default_ai_model' => 'openai'
    );
    
    foreach ($default_settings as $key => $value) {
        if (!get_option('ai_post_automation_' . $key)) {
            update_option('ai_post_automation_' . $key, $value);
        }
    }
    
    // Clear any existing cron jobs
    wp_clear_scheduled_hook('ai_post_automation_generate_scheduled_post');
    
    // Set up cron job for scheduled posts
    if (!wp_next_scheduled('ai_post_automation_generate_scheduled_post')) {
        wp_schedule_event(time(), 'hourly', 'ai_post_automation_generate_scheduled_post');
    }
}

/**
 * Plugin deactivation hook
 */
function ai_post_automation_deactivate() {
    // Clear scheduled events
    wp_clear_scheduled_hook('ai_post_automation_generate_scheduled_post');
    
    // Note: We don't delete data on deactivation, only on uninstall
}

/**
 * Plugin uninstall hook
 */
function ai_post_automation_uninstall() {
    if (!defined('WP_UNINSTALL_PLUGIN')) {
        exit;
    }
    
    // Include necessary files
    require_once plugin_dir_path(__FILE__) . 'includes/config.php';
    require_once plugin_dir_path(__FILE__) . 'includes/class-database.php';
    
    // Clean up all plugin data
    ai_post_automation_uninstall_cleanup();
}

// Hook for scheduled post generation
add_action('ai_post_automation_generate_scheduled_post', 'ai_post_automation_process_scheduled_posts');

/**
 * Process scheduled posts
 */
function ai_post_automation_process_scheduled_posts() {
    $database = new AIPostAutomation_Database();
    $post_generator = new AIPostAutomation_PostGenerator();
    
    // Get pending scheduled topics
    $pending_topics = $database->get_pending_topics(5); // Process 5 at a time
    
    foreach ($pending_topics as $topic_data) {
        $result = $post_generator->generate_scheduled_post($topic_data['id']);
        
        if ($result && $result['success']) {
            ai_post_automation_log("Scheduled post generated for topic: " . $topic_data['topic']);
        } else {
            ai_post_automation_log("Failed to generate scheduled post for topic: " . $topic_data['topic'], 'error');
        }
        
        // Add delay between generations to avoid rate limiting
        sleep(2);
    }
}
