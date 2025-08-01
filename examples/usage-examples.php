<?php
/**
 * Example usage of AI Post Automation Plugin
 * 
 * This file shows how to programmatically use the plugin features
 * Place this code in your theme's functions.php or a custom plugin
 */

// Example 1: Generate a single post programmatically
function example_generate_ai_post() {
    // Make sure the plugin is active
    if (!class_exists('AIPostAutomation_PostGenerator')) {
        return false;
    }
    
    $post_generator = new AIPostAutomation_PostGenerator();
    
    $topic = "The Benefits of Renewable Energy for Small Businesses";
    $ai_model = "openai"; // or "gemini", "claude", "deepseek"
    
    $result = $post_generator->generate_post($topic, $ai_model);
    
    if ($result['success']) {
        echo "Post generated successfully! Post ID: " . $result['post_id'];
        return $result['post_id'];
    } else {
        echo "Error: " . $result['message'];
        return false;
    }
}

// Example 2: Generate multiple posts in bulk
function example_bulk_generate_posts() {
    if (!class_exists('AIPostAutomation_PostGenerator')) {
        return false;
    }
    
    $post_generator = new AIPostAutomation_PostGenerator();
    
    $topics = array(
        "How to Start a Sustainable Garden",
        "Digital Marketing Trends for 2025",
        "The Future of Remote Work",
        "Healthy Meal Prep Ideas for Busy Professionals",
        "Introduction to Cryptocurrency for Beginners"
    );
    
    $ai_model = "gemini";
    
    $results = $post_generator->bulk_generate_posts($topics, $ai_model);
    
    foreach ($results as $result) {
        echo "Topic: " . $result['topic'] . " - ";
        if ($result['result']['success']) {
            echo "Success! Post ID: " . $result['result']['post_id'] . "\n";
        } else {
            echo "Failed: " . $result['result']['message'] . "\n";
        }
    }
    
    return $results;
}

// Example 3: Schedule a post for later generation
function example_schedule_post() {
    if (!class_exists('AIPostAutomation_PostGenerator')) {
        return false;
    }
    
    $post_generator = new AIPostAutomation_PostGenerator();
    
    $topic = "Weekly Tech News Roundup";
    $ai_model = "claude";
    $schedule_time = strtotime('+1 hour'); // Schedule for 1 hour from now
    
    $topic_id = $post_generator->schedule_post_generation($topic, $ai_model, $schedule_time);
    
    if ($topic_id) {
        echo "Post scheduled successfully! Topic ID: " . $topic_id;
        return $topic_id;
    } else {
        echo "Failed to schedule post";
        return false;
    }
}

// Example 4: Check if AI models are configured
function example_check_ai_models() {
    if (!function_exists('ai_post_automation_get_configured_models')) {
        return false;
    }
    
    $configured_models = ai_post_automation_get_configured_models();
    
    if (empty($configured_models)) {
        echo "No AI models are configured. Please add API keys in the settings.";
        return false;
    }
    
    echo "Configured AI models:\n";
    foreach ($configured_models as $key => $model) {
        echo "- " . $model['name'] . " (" . $key . ")\n";
    }
    
    return $configured_models;
}

// Example 5: Get generation statistics
function example_get_statistics() {
    if (!class_exists('AIPostAutomation_Database')) {
        return false;
    }
    
    $database = new AIPostAutomation_Database();
    $stats = $database->get_topic_statistics();
    
    echo "AI Post Generation Statistics:\n";
    echo "Total topics: " . $stats['total'] . "\n";
    echo "Completed: " . $stats['completed'] . "\n";
    echo "Pending: " . $stats['pending'] . "\n";
    echo "Failed: " . $stats['failed'] . "\n";
    echo "Done: " . $stats['done'] . "\n";
    
    if (!empty($stats['by_model'])) {
        echo "\nBy AI Model:\n";
        foreach ($stats['by_model'] as $model => $count) {
            echo "- " . ucfirst($model) . ": " . $count . "\n";
        }
    }
    
    return $stats;
}

// Example 6: Custom hook to generate posts automatically
function example_auto_generate_weekly_posts() {
    // This would typically be called by a cron job
    $weekly_topics = array(
        "Monday Motivation: Setting Goals for the Week",
        "Tech Tuesday: Latest Software Updates",
        "Wednesday Wisdom: Industry Best Practices",
        "Thursday Thoughts: Market Analysis",
        "Friday Focus: Week Recap and Next Steps"
    );
    
    $current_day = date('l');
    $topic_map = array(
        'Monday' => $weekly_topics[0],
        'Tuesday' => $weekly_topics[1],
        'Wednesday' => $weekly_topics[2],
        'Thursday' => $weekly_topics[3],
        'Friday' => $weekly_topics[4]
    );
    
    if (isset($topic_map[$current_day])) {
        return example_generate_ai_post_with_topic($topic_map[$current_day]);
    }
    
    return false;
}

function example_generate_ai_post_with_topic($topic) {
    if (!class_exists('AIPostAutomation_PostGenerator')) {
        return false;
    }
    
    $post_generator = new AIPostAutomation_PostGenerator();
    
    // Use a random configured AI model
    $configured_models = ai_post_automation_get_configured_models();
    if (empty($configured_models)) {
        return false;
    }
    
    $model_keys = array_keys($configured_models);
    $random_model = $model_keys[array_rand($model_keys)];
    
    return $post_generator->generate_post($topic, $random_model);
}

// Example 7: Hook into WordPress cron to run daily
// Add this to your theme's functions.php
/*
// Schedule the daily post generation
if (!wp_next_scheduled('daily_ai_post_generation')) {
    wp_schedule_event(time(), 'daily', 'daily_ai_post_generation');
}

// Hook the function to the scheduled event
add_action('daily_ai_post_generation', 'example_auto_generate_weekly_posts');
*/

// Example 8: Add a shortcode to display generation stats
function ai_post_stats_shortcode($atts) {
    $atts = shortcode_atts(array(
        'format' => 'list' // 'list' or 'table'
    ), $atts);
    
    if (!class_exists('AIPostAutomation_Database')) {
        return 'AI Post Automation plugin not active.';
    }
    
    $database = new AIPostAutomation_Database();
    $stats = $database->get_topic_statistics();
    
    if ($atts['format'] === 'table') {
        $output = '<table class="ai-post-stats">';
        $output .= '<tr><th>Status</th><th>Count</th></tr>';
        $output .= '<tr><td>Total</td><td>' . $stats['total'] . '</td></tr>';
        $output .= '<tr><td>Completed</td><td>' . $stats['completed'] . '</td></tr>';
        $output .= '<tr><td>Pending</td><td>' . $stats['pending'] . '</td></tr>';
        $output .= '<tr><td>Failed</td><td>' . $stats['failed'] . '</td></tr>';
        $output .= '</table>';
    } else {
        $output = '<ul class="ai-post-stats">';
        $output .= '<li>Total topics: ' . $stats['total'] . '</li>';
        $output .= '<li>Completed: ' . $stats['completed'] . '</li>';
        $output .= '<li>Pending: ' . $stats['pending'] . '</li>';
        $output .= '<li>Failed: ' . $stats['failed'] . '</li>';
        $output .= '</ul>';
    }
    
    return $output;
}

// Uncomment the line below to register the shortcode
// add_shortcode('ai_post_stats', 'ai_post_stats_shortcode');

/*
Usage examples:

1. Generate a single post:
   example_generate_ai_post();

2. Generate multiple posts:
   example_bulk_generate_posts();

3. Schedule a post:
   example_schedule_post();

4. Check configured models:
   example_check_ai_models();

5. Get statistics:
   example_get_statistics();

6. Use the shortcode in posts/pages:
   [ai_post_stats]
   [ai_post_stats format="table"]

Remember to:
- Configure your AI API keys first
- Test with a single post before bulk generation
- Monitor your API usage and costs
- Review generated content before publishing
*/
