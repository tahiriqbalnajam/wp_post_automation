<?php

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class AIPostAutomation_Database {
    
    private $table_name;
    
    public function __construct() {
        global $wpdb;
        $this->table_name = $wpdb->prefix . 'ai_post_automation_topics';
    }
    
    public function create_tables() {
        global $wpdb;
        
        $charset_collate = $wpdb->get_charset_collate();
        
        $sql = "CREATE TABLE {$this->table_name} (
            id int(11) NOT NULL AUTO_INCREMENT,
            topic varchar(255) NOT NULL,
            ai_model varchar(50) NOT NULL,
            post_id int(11) DEFAULT NULL,
            status varchar(20) DEFAULT 'pending',
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            completed_at datetime DEFAULT NULL,
            error_message text DEFAULT NULL,
            PRIMARY KEY (id),
            KEY topic_index (topic),
            KEY status_index (status),
            KEY created_at_index (created_at)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }
    
    public function save_topic($topic, $ai_model, $post_id = null, $status = 'pending') {
        global $wpdb;
        
        $data = array(
            'topic' => sanitize_text_field($topic),
            'ai_model' => sanitize_text_field($ai_model),
            'status' => sanitize_text_field($status),
            'created_at' => current_time('mysql')
        );
        
        if ($post_id) {
            $data['post_id'] = intval($post_id);
            $data['completed_at'] = current_time('mysql');
        }
        
        $result = $wpdb->insert($this->table_name, $data);
        
        if ($result === false) {
            return false;
        }
        
        return $wpdb->insert_id;
    }
    
    public function get_topic($topic_id) {
        global $wpdb;
        
        $topic_id = intval($topic_id);
        
        return $wpdb->get_row(
            $wpdb->prepare("SELECT * FROM {$this->table_name} WHERE id = %d", $topic_id),
            ARRAY_A
        );
    }
    
    public function get_topics($limit = 20, $offset = 0, $status = null) {
        global $wpdb;
        
        $limit = intval($limit);
        $offset = intval($offset);
        
        $where_clause = '';
        if ($status) {
            $where_clause = $wpdb->prepare(' WHERE status = %s', $status);
        }
        
        return $wpdb->get_results(
            "SELECT * FROM {$this->table_name}{$where_clause} ORDER BY created_at DESC LIMIT {$limit} OFFSET {$offset}",
            ARRAY_A
        );
    }
    
    public function update_topic_status($topic_id, $status, $post_id = null, $error_message = null) {
        global $wpdb;
        
        $topic_id = intval($topic_id);
        $data = array(
            'status' => sanitize_text_field($status)
        );
        
        if ($status === 'completed') {
            $data['completed_at'] = current_time('mysql');
            if ($post_id) {
                $data['post_id'] = intval($post_id);
            }
        }
        
        if ($error_message) {
            $data['error_message'] = sanitize_text_field($error_message);
        }
        
        return $wpdb->update(
            $this->table_name,
            $data,
            array('id' => $topic_id)
        );
    }
    
    public function mark_topic_as_done($topic_id) {
        return $this->update_topic_status($topic_id, 'done');
    }
    
    public function get_topic_statistics() {
        global $wpdb;
        
        $stats = $wpdb->get_results(
            "SELECT 
                status,
                COUNT(*) as count,
                ai_model
            FROM {$this->table_name} 
            GROUP BY status, ai_model",
            ARRAY_A
        );
        
        $formatted_stats = array(
            'total' => 0,
            'completed' => 0,
            'pending' => 0,
            'failed' => 0,
            'done' => 0,
            'by_model' => array()
        );
        
        foreach ($stats as $stat) {
            $formatted_stats['total'] += $stat['count'];
            $formatted_stats[$stat['status']] += $stat['count'];
            
            if (!isset($formatted_stats['by_model'][$stat['ai_model']])) {
                $formatted_stats['by_model'][$stat['ai_model']] = 0;
            }
            $formatted_stats['by_model'][$stat['ai_model']] += $stat['count'];
        }
        
        return $formatted_stats;
    }
    
    public function delete_topic($topic_id) {
        global $wpdb;
        
        $topic_id = intval($topic_id);
        
        return $wpdb->delete(
            $this->table_name,
            array('id' => $topic_id),
            array('%d')
        );
    }
    
    public function get_pending_topics($limit = 10) {
        return $this->get_topics($limit, 0, 'pending');
    }
    
    public function get_completed_topics($limit = 20, $offset = 0) {
        return $this->get_topics($limit, $offset, 'completed');
    }
    
    public function search_topics($search_term, $limit = 20) {
        global $wpdb;
        
        $search_term = '%' . $wpdb->esc_like($search_term) . '%';
        $limit = intval($limit);
        
        return $wpdb->get_results(
            $wpdb->prepare(
                "SELECT * FROM {$this->table_name} 
                WHERE topic LIKE %s 
                ORDER BY created_at DESC 
                LIMIT %d",
                $search_term,
                $limit
            ),
            ARRAY_A
        );
    }
}
