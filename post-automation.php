<?php
/**
 * Plugin Name: AI Post Automation
 * Plugin URI: https://yourwebsite.com/ai-post-automation
 * Description: Automatically generate WordPress posts using AI models (OpenAI, Gemini, Claude, DeepSeek) with SEO optimization.
 * Version: 1.0.0
 * Author: Your Name
 * License: GPL v2 or later
 * Text Domain: ai-post-automation
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('AI_POST_AUTOMATION_VERSION', '1.0.0');
define('AI_POST_AUTOMATION_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('AI_POST_AUTOMATION_PLUGIN_URL', plugin_dir_url(__FILE__));

// Include required files immediately
require_once AI_POST_AUTOMATION_PLUGIN_DIR . 'includes/config.php';
require_once AI_POST_AUTOMATION_PLUGIN_DIR . 'includes/class-database.php';
require_once AI_POST_AUTOMATION_PLUGIN_DIR . 'includes/class-ai-providers.php';
require_once AI_POST_AUTOMATION_PLUGIN_DIR . 'includes/class-post-generator.php';
require_once AI_POST_AUTOMATION_PLUGIN_DIR . 'includes/class-admin-page.php';
require_once AI_POST_AUTOMATION_PLUGIN_DIR . 'includes/activation.php';

// Main plugin class
class AIPostAutomation {
    
    public function __construct() {
        add_action('init', array($this, 'init'));
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));
        add_action('wp_ajax_generate_post', array($this, 'ajax_generate_post'));
        add_action('wp_ajax_save_settings', array($this, 'ajax_save_settings'));
        add_action('wp_ajax_mark_topic_done', array($this, 'ajax_mark_topic_done'));
        
        register_activation_hook(__FILE__, array($this, 'activate'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));
    }
    
    public function init() {
        // Load text domain
        load_plugin_textdomain('ai-post-automation', false, dirname(plugin_basename(__FILE__)) . '/languages');
    }
    
    public function add_admin_menu() {
        add_menu_page(
            __('AI Post Automation', 'ai-post-automation'),
            __('AI Posts', 'ai-post-automation'),
            'manage_options',
            'ai-post-automation',
            array($this, 'admin_page'),
            'dashicons-robot',
            30
        );
        
        add_submenu_page(
            'ai-post-automation',
            __('Settings', 'ai-post-automation'),
            __('Settings', 'ai-post-automation'),
            'manage_options',
            'ai-post-automation-settings',
            array($this, 'settings_page')
        );
    }
    
    public function admin_page() {
        $admin_page = new AIPostAutomation_AdminPage();
        $admin_page->render();
    }
    
    public function settings_page() {
        $admin_page = new AIPostAutomation_AdminPage();
        $admin_page->render_settings();
    }
    
    public function enqueue_admin_scripts($hook) {
        if (strpos($hook, 'ai-post-automation') === false) {
            return;
        }
        
        wp_enqueue_script('ai-post-automation-admin', AI_POST_AUTOMATION_PLUGIN_URL . 'assets/js/admin.js', array('jquery'), AI_POST_AUTOMATION_VERSION, true);
        wp_enqueue_style('ai-post-automation-admin', AI_POST_AUTOMATION_PLUGIN_URL . 'assets/css/admin.css', array(), AI_POST_AUTOMATION_VERSION);
        
        wp_localize_script('ai-post-automation-admin', 'aiPostAutomation', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('ai_post_automation_nonce'),
            'strings' => array(
                'generating' => __('Generating post...', 'ai-post-automation'),
                'success' => __('Post generated successfully!', 'ai-post-automation'),
                'error' => __('Error generating post. Please try again.', 'ai-post-automation'),
            )
        ));
    }
    
    public function ajax_generate_post() {
        check_ajax_referer('ai_post_automation_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_die(__('Unauthorized', 'ai-post-automation'));
        }
        
        $topic = sanitize_text_field($_POST['topic']);
        $ai_model = sanitize_text_field($_POST['ai_model']);
        
        $post_generator = new AIPostAutomation_PostGenerator();
        $result = $post_generator->generate_post($topic, $ai_model);
        
        wp_send_json($result);
    }
    
    public function ajax_save_settings() {
        check_ajax_referer('ai_post_automation_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_die(__('Unauthorized', 'ai-post-automation'));
        }
        
        $settings = $_POST['settings'];
        
        foreach ($settings as $key => $value) {
            update_option('ai_post_automation_' . $key, sanitize_text_field($value));
        }
        
        wp_send_json_success(__('Settings saved successfully!', 'ai-post-automation'));
    }
    
    public function ajax_mark_topic_done() {
        check_ajax_referer('ai_post_automation_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_die(__('Unauthorized', 'ai-post-automation'));
        }
        
        $topic_id = intval($_POST['topic_id']);
        $database = new AIPostAutomation_Database();
        $result = $database->mark_topic_as_done($topic_id);
        
        wp_send_json($result);
    }
    
    public function activate() {
        ai_post_automation_activate();
    }
    
    public function deactivate() {
        ai_post_automation_deactivate();
    }
}

// Initialize the plugin
new AIPostAutomation();
