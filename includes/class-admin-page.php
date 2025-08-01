<?php

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class AIPostAutomation_AdminPage {
    
    private $database;
    private $post_generator;
    
    public function __construct() {
        $this->database = new AIPostAutomation_Database();
        $this->post_generator = new AIPostAutomation_PostGenerator();
    }
    
    public function render() {
        $active_tab = isset($_GET['tab']) ? $_GET['tab'] : 'generate';
        
        ?>
        <div class="wrap">
            <h1><?php _e('AI Post Automation', 'ai-post-automation'); ?></h1>
            
            <nav class="nav-tab-wrapper">
                <a href="?page=ai-post-automation&tab=generate" class="nav-tab <?php echo $active_tab == 'generate' ? 'nav-tab-active' : ''; ?>">
                    <?php _e('Generate Posts', 'ai-post-automation'); ?>
                </a>
                <a href="?page=ai-post-automation&tab=history" class="nav-tab <?php echo $active_tab == 'history' ? 'nav-tab-active' : ''; ?>">
                    <?php _e('History', 'ai-post-automation'); ?>
                </a>
                <a href="?page=ai-post-automation&tab=bulk" class="nav-tab <?php echo $active_tab == 'bulk' ? 'nav-tab-active' : ''; ?>">
                    <?php _e('Bulk Generate', 'ai-post-automation'); ?>
                </a>
            </nav>
            
            <div class="tab-content">
                <?php
                switch ($active_tab) {
                    case 'generate':
                        $this->render_generate_tab();
                        break;
                    case 'history':
                        $this->render_history_tab();
                        break;
                    case 'bulk':
                        $this->render_bulk_tab();
                        break;
                }
                ?>
            </div>
        </div>
        <?php
    }
    
    private function render_generate_tab() {
        ?>
        <div class="ai-post-automation-generate">
            <h2><?php _e('Generate New Post', 'ai-post-automation'); ?></h2>
            
            <form id="ai-post-generation-form">
                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label for="topic"><?php _e('Topic', 'ai-post-automation'); ?></label>
                        </th>
                        <td>
                            <textarea id="topic" name="topic" rows="3" cols="50" class="large-text" 
                                placeholder="<?php _e('Enter the topic for your post...', 'ai-post-automation'); ?>"></textarea>
                            <p class="description"><?php _e('Describe what you want the post to be about.', 'ai-post-automation'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="ai_model"><?php _e('AI Model', 'ai-post-automation'); ?></label>
                        </th>
                        <td>
                            <select id="ai_model" name="ai_model" class="regular-text">
                                <option value="openai"><?php _e('OpenAI (GPT-3.5 Turbo)', 'ai-post-automation'); ?></option>
                                <option value="gemini"><?php _e('Google Gemini Pro', 'ai-post-automation'); ?></option>
                                <option value="claude"><?php _e('Anthropic Claude', 'ai-post-automation'); ?></option>
                                <option value="deepseek"><?php _e('DeepSeek Chat', 'ai-post-automation'); ?></option>
                            </select>
                            <p class="description"><?php _e('Choose which AI model to use for content generation.', 'ai-post-automation'); ?></p>
                        </td>
                    </tr>
                </table>
                
                <p class="submit">
                    <button type="submit" class="button button-primary" id="generate-post-btn">
                        <?php _e('Generate Post', 'ai-post-automation'); ?>
                    </button>
                    <span class="spinner" id="generation-spinner"></span>
                </p>
            </form>
            
            <div id="generation-result" style="display: none;"></div>
        </div>
        <?php
    }
    
    private function render_history_tab() {
        $topics = $this->database->get_topics(50);
        $stats = $this->database->get_topic_statistics();
        ?>
        <div class="ai-post-automation-history">
            <h2><?php _e('Generation History', 'ai-post-automation'); ?></h2>
            
            <div class="stats-boxes">
                <div class="stats-box">
                    <h3><?php echo $stats['total']; ?></h3>
                    <p><?php _e('Total Topics', 'ai-post-automation'); ?></p>
                </div>
                <div class="stats-box">
                    <h3><?php echo $stats['completed']; ?></h3>
                    <p><?php _e('Completed', 'ai-post-automation'); ?></p>
                </div>
                <div class="stats-box">
                    <h3><?php echo $stats['pending']; ?></h3>
                    <p><?php _e('Pending', 'ai-post-automation'); ?></p>
                </div>
                <div class="stats-box">
                    <h3><?php echo $stats['failed']; ?></h3>
                    <p><?php _e('Failed', 'ai-post-automation'); ?></p>
                </div>
            </div>
            
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th><?php _e('Topic', 'ai-post-automation'); ?></th>
                        <th><?php _e('AI Model', 'ai-post-automation'); ?></th>
                        <th><?php _e('Status', 'ai-post-automation'); ?></th>
                        <th><?php _e('Created', 'ai-post-automation'); ?></th>
                        <th><?php _e('Post', 'ai-post-automation'); ?></th>
                        <th><?php _e('Actions', 'ai-post-automation'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($topics)) : ?>
                        <?php foreach ($topics as $topic) : ?>
                            <tr data-topic-id="<?php echo $topic['id']; ?>">
                                <td><?php echo esc_html($topic['topic']); ?></td>
                                <td><?php echo esc_html(ucfirst($topic['ai_model'])); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $topic['status']; ?>">
                                        <?php echo esc_html(ucfirst($topic['status'])); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M j, Y g:i A', strtotime($topic['created_at'])); ?></td>
                                <td>
                                    <?php if ($topic['post_id']) : ?>
                                        <a href="<?php echo get_edit_post_link($topic['post_id']); ?>" target="_blank">
                                            <?php _e('Edit Post', 'ai-post-automation'); ?>
                                        </a>
                                    <?php else : ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($topic['status'] === 'completed') : ?>
                                        <button class="button button-small mark-done-btn" data-topic-id="<?php echo $topic['id']; ?>">
                                            <?php _e('Mark Done', 'ai-post-automation'); ?>
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="6"><?php _e('No topics found.', 'ai-post-automation'); ?></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php
    }
    
    private function render_bulk_tab() {
        ?>
        <div class="ai-post-automation-bulk">
            <h2><?php _e('Bulk Generate Posts', 'ai-post-automation'); ?></h2>
            
            <form id="bulk-generation-form">
                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label for="bulk_topics"><?php _e('Topics', 'ai-post-automation'); ?></label>
                        </th>
                        <td>
                            <textarea id="bulk_topics" name="bulk_topics" rows="10" cols="50" class="large-text" 
                                placeholder="<?php _e('Enter one topic per line...', 'ai-post-automation'); ?>"></textarea>
                            <p class="description"><?php _e('Enter each topic on a new line. Each will become a separate post.', 'ai-post-automation'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="bulk_ai_model"><?php _e('AI Model', 'ai-post-automation'); ?></label>
                        </th>
                        <td>
                            <select id="bulk_ai_model" name="bulk_ai_model" class="regular-text">
                                <option value="openai"><?php _e('OpenAI (GPT-3.5 Turbo)', 'ai-post-automation'); ?></option>
                                <option value="gemini"><?php _e('Google Gemini Pro', 'ai-post-automation'); ?></option>
                                <option value="claude"><?php _e('Anthropic Claude', 'ai-post-automation'); ?></option>
                                <option value="deepseek"><?php _e('DeepSeek Chat', 'ai-post-automation'); ?></option>
                            </select>
                        </td>
                    </tr>
                </table>
                
                <p class="submit">
                    <button type="submit" class="button button-primary" id="bulk-generate-btn">
                        <?php _e('Generate All Posts', 'ai-post-automation'); ?>
                    </button>
                    <span class="spinner" id="bulk-spinner"></span>
                </p>
            </form>
            
            <div id="bulk-results" style="display: none;"></div>
        </div>
        <?php
    }
    
    public function render_settings() {
        if (isset($_POST['submit'])) {
            $this->save_settings();
        }
        
        $settings = $this->get_settings();
        ?>
        <div class="wrap">
            <h1><?php _e('AI Post Automation Settings', 'ai-post-automation'); ?></h1>
            
            <form method="post" action="">
                <?php wp_nonce_field('ai_post_automation_settings', 'ai_post_automation_settings_nonce'); ?>
                
                <h2><?php _e('API Keys', 'ai-post-automation'); ?></h2>
                <p><?php _e('Configure your AI provider API keys. You only need to configure the providers you plan to use.', 'ai-post-automation'); ?></p>
                
                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label for="openai_api_key"><?php _e('OpenAI API Key', 'ai-post-automation'); ?></label>
                        </th>
                        <td>
                            <input type="password" id="openai_api_key" name="openai_api_key" value="<?php echo esc_attr($settings['openai_api_key']); ?>" class="regular-text" />
                            <p class="description">
                                <?php _e('Get your API key from', 'ai-post-automation'); ?> <a href="https://platform.openai.com/api-keys" target="_blank">platform.openai.com</a>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="gemini_api_key"><?php _e('Google Gemini API Key', 'ai-post-automation'); ?></label>
                        </th>
                        <td>
                            <input type="password" id="gemini_api_key" name="gemini_api_key" value="<?php echo esc_attr($settings['gemini_api_key']); ?>" class="regular-text" />
                            <p class="description">
                                <?php _e('Get your API key from', 'ai-post-automation'); ?> <a href="https://aistudio.google.com/app/apikey" target="_blank">Google AI Studio</a>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="claude_api_key"><?php _e('Anthropic Claude API Key', 'ai-post-automation'); ?></label>
                        </th>
                        <td>
                            <input type="password" id="claude_api_key" name="claude_api_key" value="<?php echo esc_attr($settings['claude_api_key']); ?>" class="regular-text" />
                            <p class="description">
                                <?php _e('Get your API key from', 'ai-post-automation'); ?> <a href="https://console.anthropic.com/" target="_blank">Anthropic Console</a>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="deepseek_api_key"><?php _e('DeepSeek API Key', 'ai-post-automation'); ?></label>
                        </th>
                        <td>
                            <input type="password" id="deepseek_api_key" name="deepseek_api_key" value="<?php echo esc_attr($settings['deepseek_api_key']); ?>" class="regular-text" />
                            <p class="description">
                                <?php _e('Get your API key from', 'ai-post-automation'); ?> <a href="https://platform.deepseek.com/" target="_blank">DeepSeek Platform</a>
                            </p>
                        </td>
                    </tr>
                </table>
                
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }
    
    private function get_settings() {
        return array(
            'openai_api_key' => get_option('ai_post_automation_openai_api_key', ''),
            'gemini_api_key' => get_option('ai_post_automation_gemini_api_key', ''),
            'claude_api_key' => get_option('ai_post_automation_claude_api_key', ''),
            'deepseek_api_key' => get_option('ai_post_automation_deepseek_api_key', ''),
        );
    }
    
    private function save_settings() {
        if (!wp_verify_nonce($_POST['ai_post_automation_settings_nonce'], 'ai_post_automation_settings')) {
            wp_die(__('Security check failed', 'ai-post-automation'));
        }
        
        $settings = array(
            'openai_api_key',
            'gemini_api_key', 
            'claude_api_key',
            'deepseek_api_key'
        );
        
        foreach ($settings as $setting) {
            if (isset($_POST[$setting])) {
                update_option('ai_post_automation_' . $setting, sanitize_text_field($_POST[$setting]));
            }
        }
        
        echo '<div class="notice notice-success is-dismissible"><p>' . __('Settings saved successfully!', 'ai-post-automation') . '</p></div>';
    }
}
