jQuery(document).ready(function($) {
    
    // Single post generation
    $('#ai-post-generation-form').on('submit', function(e) {
        e.preventDefault();
        
        var topic = $('#topic').val().trim();
        var aiModel = $('#ai_model').val();
        
        if (!topic) {
            alert('Please enter a topic.');
            return;
        }
        
        var $btn = $('#generate-post-btn');
        var $spinner = $('#generation-spinner');
        var $result = $('#generation-result');
        
        $btn.prop('disabled', true);
        $spinner.addClass('is-active');
        $result.hide();
        
        $.ajax({
            url: aiPostAutomation.ajax_url,
            type: 'POST',
            data: {
                action: 'generate_post',
                topic: topic,
                ai_model: aiModel,
                nonce: aiPostAutomation.nonce
            },
            success: function(response) {
                $spinner.removeClass('is-active');
                $btn.prop('disabled', false);
                
                if (response.success) {
                    $result.html(
                        '<div class="notice notice-success">' +
                        '<p><strong>' + aiPostAutomation.strings.success + '</strong></p>' +
                        '<p>Post Title: <strong>' + response.post_title + '</strong></p>' +
                        '<p><a href="' + response.edit_link + '" target="_blank">Edit Post</a></p>' +
                        '</div>'
                    ).show();
                    
                    // Clear form
                    $('#topic').val('');
                    
                    // Refresh history if on history tab
                    if ($('.nav-tab-active').text().trim() === 'History') {
                        location.reload();
                    }
                } else {
                    $result.html(
                        '<div class="notice notice-error">' +
                        '<p><strong>' + aiPostAutomation.strings.error + '</strong></p>' +
                        '<p>' + response.message + '</p>' +
                        '</div>'
                    ).show();
                }
            },
            error: function() {
                $spinner.removeClass('is-active');
                $btn.prop('disabled', false);
                $result.html(
                    '<div class="notice notice-error">' +
                    '<p><strong>' + aiPostAutomation.strings.error + '</strong></p>' +
                    '</div>'
                ).show();
            }
        });
    });
    
    // Bulk post generation
    $('#bulk-generation-form').on('submit', function(e) {
        e.preventDefault();
        
        var topics = $('#bulk_topics').val().trim().split('\n').filter(function(topic) {
            return topic.trim().length > 0;
        });
        
        var aiModel = $('#bulk_ai_model').val();
        
        if (topics.length === 0) {
            alert('Please enter at least one topic.');
            return;
        }
        
        var $btn = $('#bulk-generate-btn');
        var $spinner = $('#bulk-spinner');
        var $result = $('#bulk-results');
        
        $btn.prop('disabled', true);
        $spinner.addClass('is-active');
        $result.html('<div class="notice notice-info"><p>Generating ' + topics.length + ' posts... This may take several minutes.</p></div>').show();
        
        // Process topics one by one to avoid rate limiting
        processBulkTopics(topics, aiModel, 0, $result, function() {
            $spinner.removeClass('is-active');
            $btn.prop('disabled', false);
            $('#bulk_topics').val('');
        });
    });
    
    function processBulkTopics(topics, aiModel, index, $result, callback) {
        if (index >= topics.length) {
            $result.append('<div class="notice notice-success"><p><strong>Bulk generation completed!</strong></p></div>');
            callback();
            return;
        }
        
        var topic = topics[index].trim();
        var progressPercent = Math.round(((index + 1) / topics.length) * 100);
        
        $result.find('.notice-info p').text('Processing topic ' + (index + 1) + ' of ' + topics.length + ' (' + progressPercent + '%): ' + topic);
        
        $.ajax({
            url: aiPostAutomation.ajax_url,
            type: 'POST',
            data: {
                action: 'generate_post',
                topic: topic,
                ai_model: aiModel,
                nonce: aiPostAutomation.nonce
            },
            success: function(response) {
                if (response.success) {
                    $result.append(
                        '<div class="notice notice-success is-dismissible">' +
                        '<p><strong>✓ ' + topic + '</strong> - <a href="' + response.edit_link + '" target="_blank">Edit Post</a></p>' +
                        '</div>'
                    );
                } else {
                    $result.append(
                        '<div class="notice notice-error is-dismissible">' +
                        '<p><strong>✗ ' + topic + '</strong> - ' + response.message + '</p>' +
                        '</div>'
                    );
                }
                
                // Process next topic after a short delay
                setTimeout(function() {
                    processBulkTopics(topics, aiModel, index + 1, $result, callback);
                }, 2000);
            },
            error: function() {
                $result.append(
                    '<div class="notice notice-error is-dismissible">' +
                    '<p><strong>✗ ' + topic + '</strong> - Network error</p>' +
                    '</div>'
                );
                
                // Process next topic after a short delay
                setTimeout(function() {
                    processBulkTopics(topics, aiModel, index + 1, $result, callback);
                }, 2000);
            }
        });
    }
    
    // Mark topic as done
    $('.mark-done-btn').on('click', function(e) {
        e.preventDefault();
        
        var topicId = $(this).data('topic-id');
        var $btn = $(this);
        var $row = $btn.closest('tr');
        
        $btn.prop('disabled', true);
        
        $.ajax({
            url: aiPostAutomation.ajax_url,
            type: 'POST',
            data: {
                action: 'mark_topic_done',
                topic_id: topicId,
                nonce: aiPostAutomation.nonce
            },
            success: function(response) {
                if (response.success) {
                    $row.find('.status-badge').removeClass('status-completed').addClass('status-done').text('Done');
                    $btn.remove();
                } else {
                    alert('Failed to mark topic as done.');
                    $btn.prop('disabled', false);
                }
            },
            error: function() {
                alert('Network error occurred.');
                $btn.prop('disabled', false);
            }
        });
    });
    
    // Auto-save settings
    $('#ai-post-automation-settings input').on('change', function() {
        var $input = $(this);
        var value = $input.val();
        var setting = $input.attr('name');
        
        // Visual feedback
        $input.css('border-color', '#0073aa');
        
        setTimeout(function() {
            $input.css('border-color', '');
        }, 1000);
    });
    
    // Show/hide API key values
    $('input[type="password"]').each(function() {
        var $input = $(this);
        var $toggle = $('<button type="button" class="button button-small" style="margin-left: 5px;">Show</button>');
        
        $input.after($toggle);
        
        $toggle.on('click', function() {
            if ($input.attr('type') === 'password') {
                $input.attr('type', 'text');
                $toggle.text('Hide');
            } else {
                $input.attr('type', 'password');
                $toggle.text('Show');
            }
        });
    });
    
    // Real-time topic counter for bulk generation
    $('#bulk_topics').on('input', function() {
        var topics = $(this).val().trim().split('\n').filter(function(topic) {
            return topic.trim().length > 0;
        });
        
        var $counter = $('#topic-counter');
        if ($counter.length === 0) {
            $counter = $('<p id="topic-counter" class="description"></p>');
            $(this).after($counter);
        }
        
        if (topics.length > 0) {
            $counter.text(topics.length + ' topics will be generated.');
        } else {
            $counter.text('');
        }
    });
    
    // Confirm bulk generation if many topics
    $('#bulk-generation-form').on('submit', function(e) {
        var topics = $('#bulk_topics').val().trim().split('\n').filter(function(topic) {
            return topic.trim().length > 0;
        });
        
        if (topics.length > 10) {
            if (!confirm('You are about to generate ' + topics.length + ' posts. This may take a long time and use significant API credits. Continue?')) {
                e.preventDefault();
                return false;
            }
        }
    });
});
