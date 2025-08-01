# AI Post Automation - WordPress Plugin

A powerful WordPress plugin that automatically generates high-quality blog posts using multiple AI models including OpenAI, Google Gemini, Anthropic Claude, and DeepSeek.

## Features

### 🤖 Multiple AI Providers
- **OpenAI GPT-3.5 Turbo** - Fast and reliable content generation
- **Google Gemini Pro** - Advanced reasoning and creativity
- **Anthropic Claude** - Thoughtful and nuanced content
- **DeepSeek Chat** - Cost-effective AI generation

### 📝 Complete Post Generation
- **Full Blog Posts** - Generate complete, well-structured articles
- **SEO Optimization** - Automatic meta descriptions and keywords
- **Smart Formatting** - Proper HTML structure with headings and paragraphs
- **Tag Generation** - Relevant tags for better categorization

### 📊 Management Features
- **Topic Tracking** - Track all generated content topics
- **Status Management** - Mark topics as done when published
- **Generation History** - View all past generations with statistics
- **Bulk Generation** - Generate multiple posts at once

### 🎯 User-Friendly Interface
- **Clean Admin Panel** - Easy-to-use WordPress admin interface
- **Progress Tracking** - Real-time feedback during generation
- **Error Handling** - Clear error messages and troubleshooting
- **Responsive Design** - Works on all devices

## Installation

1. **Download the Plugin**
   - Download the plugin files
   - Upload to `/wp-content/plugins/post_automation/`

2. **Activate the Plugin**
   - Go to WordPress Admin → Plugins
   - Find "AI Post Automation" and click "Activate"

3. **Configure API Keys**
   - Go to WordPress Admin → AI Posts → Settings
   - Add your API keys for the AI providers you want to use

## Configuration

### API Keys Setup

You need at least one API key from the supported providers:

#### OpenAI
1. Visit [OpenAI Platform](https://platform.openai.com/api-keys)
2. Create an account and generate an API key
3. Add the key in plugin settings

#### Google Gemini
1. Visit [Google AI Studio](https://aistudio.google.com/app/apikey)
2. Create a Google account and generate an API key
3. Add the key in plugin settings

#### Anthropic Claude
1. Visit [Anthropic Console](https://console.anthropic.com/)
2. Create an account and generate an API key
3. Add the key in plugin settings

#### DeepSeek
1. Visit [DeepSeek Platform](https://platform.deepseek.com/)
2. Create an account and generate an API key
3. Add the key in plugin settings

## Usage

### Single Post Generation

1. **Navigate to AI Posts**
   - Go to WordPress Admin → AI Posts
   - Click on "Generate Posts" tab

2. **Enter Topic**
   - Describe what you want the post to be about
   - Be specific for better results

3. **Select AI Model**
   - Choose your preferred AI provider
   - Each has different strengths

4. **Generate**
   - Click "Generate Post"
   - Wait for the AI to create your content
   - Review and edit the generated post

### Bulk Generation

1. **Go to Bulk Generate Tab**
   - Navigate to WordPress Admin → AI Posts
   - Click "Bulk Generate" tab

2. **Enter Multiple Topics**
   - Add one topic per line
   - You can add as many as needed

3. **Select AI Model**
   - Choose the AI provider for all posts

4. **Generate All**
   - Click "Generate All Posts"
   - Monitor progress in real-time
   - Each post is created as a draft

### Managing Generated Content

1. **View History**
   - Check the "History" tab for all generations
   - See statistics and status of each topic

2. **Mark as Done**
   - Mark topics as "Done" when you've published them
   - Helps track your content pipeline

3. **Edit Posts**
   - All posts are created as drafts
   - Click "Edit Post" to review and publish

## Generated Content Structure

Each AI-generated post includes:

- **Title** - SEO-optimized and engaging
- **Content** - 800+ words with proper HTML formatting
- **Excerpt** - Short description for previews
- **Keywords** - 5-7 relevant SEO keywords
- **Meta Description** - 150-160 character SEO description
- **Tags** - 3-5 relevant WordPress tags

## Best Practices

### Topic Writing
- Be specific and descriptive
- Include target audience information
- Mention desired tone or style
- Add any specific requirements

### AI Model Selection
- **OpenAI** - Best for general content and speed
- **Gemini** - Great for technical or complex topics
- **Claude** - Excellent for thoughtful, nuanced content
- **DeepSeek** - Cost-effective for high-volume generation

### Content Review
- Always review generated content before publishing
- Check facts and claims for accuracy
- Customize content to match your brand voice
- Add personal insights or experiences

## API Costs

Be aware of API costs for each provider:

- **OpenAI** - ~$0.002 per 1000 tokens
- **Gemini** - Free tier available, then paid
- **Claude** - ~$0.008 per 1000 tokens  
- **DeepSeek** - Very cost-effective pricing

Estimate: ~$0.01-0.05 per post depending on length and provider.

## Troubleshooting

### Common Issues

**"API key not configured"**
- Check that you've entered the correct API key
- Ensure the key has proper permissions

**"Failed to generate content"**
- Check your internet connection
- Verify API key is valid and has credits
- Try a different AI model

**Posts not appearing**
- Generated posts are created as drafts
- Check WordPress Admin → Posts → Drafts

**Bulk generation stopping**
- Large bulk jobs may hit rate limits
- Try smaller batches (5-10 topics at a time)

### Getting Help

1. Check the plugin settings are correct
2. Verify API keys are valid
3. Test with a simple topic first
4. Contact support if issues persist

## Security

- API keys are stored securely in WordPress options
- All user inputs are sanitized
- AJAX requests use WordPress nonces
- Follows WordPress security best practices

## Requirements

- WordPress 5.0 or higher
- PHP 7.4 or higher
- Active internet connection
- API key for at least one AI provider

## Changelog

### Version 1.0.0
- Initial release
- Support for OpenAI, Gemini, Claude, DeepSeek
- Single and bulk post generation
- Topic tracking and management
- SEO optimization features

## License

This plugin is licensed under the GPL v2 or later.

## Support

For support and feature requests, please contact the plugin developer.

---

**Note**: This plugin requires API keys from third-party services. Usage costs depend on your chosen AI provider's pricing. Always review generated content before publishing.
