# Translation Files

This folder contains translation files for the Auto Video Thumbnail for Kadence plugin.

## Files

- **`auto-video-thumbnail-for-kadence.pot`** - Translation template file (Portable Object Template)
- **`auto-video-thumbnail-for-kadence-{locale}.po`** - Translation files for specific languages (created by translators)
- **`auto-video-thumbnail-for-kadence-{locale}.mo`** - Compiled translation files (created from .po files)

## Current Status

✅ The plugin infrastructure is translation-ready with text domain `auto-video-thumbnail-for-kadence`

ℹ️ **Note:** This plugin currently has no user-facing translatable strings as it works entirely in the background processing content. The `.pot` file contains only the plugin metadata (name, description, author) from the plugin header.

## For Translators

To add a translation:

1. Copy `auto-video-thumbnail-for-kadence.pot` to `auto-video-thumbnail-for-kadence-{locale}.po` (e.g., `auto-video-thumbnail-for-kadence-es_ES.po` for Spanish)
2. Translate the strings in the `.po` file using a tool like [Poedit](https://poedit.net/)
3. Compile the `.po` file to create a `.mo` file
4. Place both files in this directory

## Generating .pot File

If you add translatable strings to the plugin in the future, regenerate the `.pot` file:

### Using WP-CLI:

```bash
wp i18n make-pot . languages/auto-video-thumbnail-for-kadence.pot
```

### Using Poedit:

1. Open Poedit
2. Create new translation from source code
3. Select the plugin directory
4. Save as `.pot` file

## Text Domain

All translatable strings should use:

```php
__( 'Text to translate', 'auto-video-thumbnail-for-kadence' )
_e( 'Text to translate', 'auto-video-thumbnail-for-kadence' )
esc_html__( 'Text to translate', 'auto-video-thumbnail-for-kadence' )
esc_attr__( 'Text to translate', 'auto-video-thumbnail-for-kadence' )
```
