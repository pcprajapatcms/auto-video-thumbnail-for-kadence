# Auto Video Thumbnail for Kadence

A WordPress plugin that automatically fetches and injects YouTube and Vimeo video thumbnails into Kadence video popup blocks.

## Features

- 🎥 **Automatic Thumbnail Fetching**: Automatically retrieves high-quality thumbnails from YouTube and Vimeo
- 🔄 **Seamless Integration**: Works with Kadence Blocks video popup component
- 🌐 **Multi-Platform Support**: Supports YouTube (all URL formats) and Vimeo
- ⚡ **Lightweight**: Minimal overhead with efficient processing
- 🔒 **Secure**: Follows WordPress security best practices

## Installation

1. Upload the plugin files to `/wp-content/plugins/auto-video-thumbnail-for-kadence/`
2. Activate the plugin through the 'Plugins' menu in WordPress
3. The plugin works automatically - no configuration needed!

## Usage

Simply use Kadence Blocks' video popup component with a YouTube or Vimeo URL. The plugin will automatically:

1. Detect the video URL
2. Fetch the appropriate thumbnail
3. Inject it into the video poster image

## Supported Video URLs

### YouTube

- `https://www.youtube.com/watch?v=VIDEO_ID`
- `https://youtu.be/VIDEO_ID`
- `https://www.youtube.com/embed/VIDEO_ID`

### Vimeo

- `https://vimeo.com/VIDEO_ID`

## Development

### Requirements

- PHP 7.4 or higher
- WordPress 5.8 or higher
- Composer (for development)

### Setup for Development

1. Clone the repository
2. Install dependencies:
   ```bash
   composer install
   ```

### Code Quality

This plugin follows WordPress Coding Standards (WPCS). To check your code:

```bash
# Check coding standards
composer run phpcs

# Auto-fix coding standards issues
composer run phpcbf
```

### Running PHPCS

```bash
# Run all checks
./vendor/bin/phpcs

# Check specific file
./vendor/bin/phpcs includes/class-thumbnail.php

# Auto-fix issues
./vendor/bin/phpcbf
```

## Internationalization (i18n)

The plugin is translation-ready with text domain: `auto-video-thumbnail-for-kadence`

### For Translators

Translation files should be placed in the `/languages/` directory:

- `.pot` template file: `auto-video-thumbnail-for-kadence.pot`
- `.po` files: `auto-video-thumbnail-for-kadence-{locale}.po`
- `.mo` files: `auto-video-thumbnail-for-kadence-{locale}.mo`

## File Structure

```
auto-video-thumbnail-for-kadence/
├── auto-video-thumbnail-for-kadence.php  # Main plugin file
├── includes/
│   ├── class-init.php                     # Plugin initialization
│   ├── class-video-parser.php             # Video URL parser
│   ├── class-thumbnail.php                # Thumbnail fetcher
│   └── class-kadence-replacer.php         # Content filter
├── languages/                             # Translation files
├── composer.json                          # Composer configuration
├── phpcs.xml.dist                         # PHPCS configuration
└── README.md                              # This file
```

## Changelog

### 1.0.0

- Initial release
- YouTube thumbnail support
- Vimeo thumbnail support
- Kadence Blocks integration

## License

GPL-2.0-or-later

## Author

Dev

## Support

For issues and feature requests, please contact the plugin author.
