<?php
/**
 * Performance Optimizations
 *
 * Handles WebP conversion, lazy loading, image optimization, and caching
 *
 * @package WPTravel
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add WebP support to upload mimes
 */
function wptravel_add_webp_mime($mimes) {
    $mimes['webp'] = 'image/webp';
    return $mimes;
}
add_filter('mime_types', 'wptravel_add_webp_mime');

/**
 * Generate WebP version of uploaded images
 */
function wptravel_generate_webp_on_upload($metadata, $attachment_id) {
    if (!isset($metadata['file']) || !isset($metadata['sizes'])) {
        return $metadata;
    }

    $upload_dir = wp_upload_dir();
    $file_path = $upload_dir['basedir'] . '/' . $metadata['file'];

    // Convert original image
    wptravel_convert_to_webp($file_path);

    // Convert all sizes
    if (isset($metadata['sizes']) && is_array($metadata['sizes'])) {
        foreach ($metadata['sizes'] as $size => $size_data) {
            $size_path = dirname($file_path) . '/' . $size_data['file'];
            wptravel_convert_to_webp($size_path);
        }
    }

    return $metadata;
}
add_filter('wp_generate_attachment_metadata', 'wptravel_generate_webp_on_upload', 10, 2);

/**
 * Convert image to WebP format
 */
function wptravel_convert_to_webp($file_path) {
    if (!file_exists($file_path)) {
        return false;
    }

    $image_info = getimagesize($file_path);
    if (!$image_info) {
        return false;
    }

    $mime_type = $image_info['mime'];
    $webp_path = preg_replace('/\.(jpe?g|png)$/i', '.webp', $file_path);

    // Skip if WebP already exists
    if (file_exists($webp_path)) {
        return true;
    }

    // Create image resource based on mime type
    $image = null;
    switch ($mime_type) {
        case 'image/jpeg':
            $image = imagecreatefromjpeg($file_path);
            break;
        case 'image/png':
            $image = imagecreatefrompng($file_path);
            // Preserve transparency for PNG
            imagepalavoid($image, false);
            imagesavealpha($image, true);
            break;
        default:
            return false;
    }

    if (!$image) {
        return false;
    }

    // Convert to WebP with 85% quality (28% smaller on average)
    $success = imagewebp($image, $webp_path, 85);
    imagedestroy($image);

    return $success;
}

/**
 * Serve WebP images when available and supported
 */
function wptravel_serve_webp_images($image, $attachment_id, $size, $icon) {
    if (!$image) {
        return $image;
    }

    // Check if browser supports WebP
    $accept = isset($_SERVER['HTTP_ACCEPT']) ? $_SERVER['HTTP_ACCEPT'] : '';
    if (strpos($accept, 'image/webp') === false) {
        return $image;
    }

    // Get image source
    $image_src = is_array($image) ? $image[0] : $image;

    // Check if WebP version exists
    $webp_src = preg_replace('/\.(jpe?g|png)$/i', '.webp', $image_src);
    $webp_path = str_replace(wp_upload_dir()['baseurl'], wp_upload_dir()['basedir'], $webp_src);

    if (file_exists($webp_path)) {
        if (is_array($image)) {
            $image[0] = $webp_src;
        } else {
            $image = $webp_src;
        }
    }

    return $image;
}
add_filter('wp_get_attachment_image_src', 'wptravel_serve_webp_images', 10, 4);

/**
 * Add lazy loading to images
 */
function wptravel_add_lazy_loading($attr, $attachment, $size) {
    // Add loading="lazy" attribute
    $attr['loading'] = 'lazy';

    // Add decoding="async" for better performance
    $attr['decoding'] = 'async';

    return $attr;
}
add_filter('wp_get_attachment_image_attributes', 'wptravel_add_lazy_loading', 10, 3);

/**
 * Add lazy loading to content images
 */
function wptravel_lazy_load_content_images($content) {
    if (is_feed() || is_preview()) {
        return $content;
    }

    // Add loading="lazy" to img tags that don't have it
    $content = preg_replace(
        '/<img(?![^>]*\bloading=)([^>]*)>/i',
        '<img loading="lazy" decoding="async"$1>',
        $content
    );

    return $content;
}
add_filter('the_content', 'wptravel_lazy_load_content_images', 20);

/**
 * Add picture element with WebP fallback
 */
function wptravel_picture_element($html, $post_id, $post_thumbnail_id, $size, $attr) {
    // Get image sources
    $image_src = wp_get_attachment_image_src($post_thumbnail_id, $size);
    if (!$image_src) {
        return $html;
    }

    $webp_src = preg_replace('/\.(jpe?g|png)$/i', '.webp', $image_src[0]);
    $webp_path = str_replace(wp_upload_dir()['baseurl'], wp_upload_dir()['basedir'], $webp_src);

    // Only create picture element if WebP exists
    if (!file_exists($webp_path)) {
        return $html;
    }

    $alt = get_post_meta($post_thumbnail_id, '_wp_attachment_image_alt', true);
    $width = $image_src[1];
    $height = $image_src[2];

    $picture = '<picture>';
    $picture .= sprintf('<source srcset="%s" type="image/webp" />', esc_url($webp_src));
    $picture .= sprintf(
        '<img src="%s" alt="%s" width="%d" height="%d" loading="lazy" decoding="async" />',
        esc_url($image_src[0]),
        esc_attr($alt),
        $width,
        $height
    );
    $picture .= '</picture>';

    return $picture;
}
// Uncomment to use picture element instead of img tags
// add_filter('post_thumbnail_html', 'wptravel_picture_element', 10, 5);

/**
 * Optimize image quality on upload
 */
function wptravel_optimize_image_quality($quality, $mime_type) {
    // Set JPEG quality to 85% for optimal file size/quality balance
    if ($mime_type === 'image/jpeg') {
        return 85;
    }

    return $quality;
}
add_filter('jpeg_quality', function() { return 85; }, 10, 1);
add_filter('wp_editor_set_quality', 'wptravel_optimize_image_quality', 10, 2);

/**
 * Add width and height attributes to images for CLS prevention
 */
function wptravel_add_image_dimensions($html, $attachment_id) {
    if (preg_match('/<img[^>]+>/', $html, $matches)) {
        $img_tag = $matches[0];

        // Check if width and height already exist
        if (strpos($img_tag, 'width=') === false || strpos($img_tag, 'height=') === false) {
            $image_meta = wp_get_attachment_metadata($attachment_id);

            if (isset($image_meta['width']) && isset($image_meta['height'])) {
                $width = $image_meta['width'];
                $height = $image_meta['height'];

                // Add width and height
                $img_tag = str_replace('<img', sprintf('<img width="%d" height="%d"', $width, $height), $img_tag);
                $html = str_replace($matches[0], $img_tag, $html);
            }
        }
    }

    return $html;
}
add_filter('wp_get_attachment_image', 'wptravel_add_image_dimensions', 10, 2);

/**
 * Remove query strings from static resources for better caching
 */
function wptravel_remove_query_strings($src) {
    if (strpos($src, '?ver=')) {
        $src = remove_query_arg('ver', $src);
    }
    return $src;
}
add_filter('style_loader_src', 'wptravel_remove_query_strings', 10, 1);
add_filter('script_loader_src', 'wptravel_remove_query_strings', 10, 1);

/**
 * Add browser caching headers
 */
function wptravel_add_cache_headers() {
    if (!is_admin()) {
        // Cache pages for 1 hour
        header('Cache-Control: public, max-age=3600');

        // Add ETag for cache validation
        $etag = md5($_SERVER['REQUEST_URI']);
        header('ETag: "' . $etag . '"');

        // Check if client has cached version
        if (isset($_SERVER['HTTP_IF_NONE_MATCH']) && $_SERVER['HTTP_IF_NONE_MATCH'] === '"' . $etag . '"') {
            header('HTTP/1.1 304 Not Modified');
            exit;
        }
    }
}
add_action('send_headers', 'wptravel_add_cache_headers');

/**
 * Preload critical resources
 */
function wptravel_preload_resources() {
    // Preload main stylesheet
    echo '<link rel="preload" as="style" href="' . esc_url(WPTRAVEL_THEME_URI . '/assets/css/style.css') . '" />' . "\n";

    // Preload main JavaScript
    echo '<link rel="preload" as="script" href="' . esc_url(WPTRAVEL_THEME_URI . '/assets/js/main.js') . '" />' . "\n";

    // Preload fonts if using custom fonts
    // echo '<link rel="preload" as="font" type="font/woff2" href="' . esc_url(WPTRAVEL_THEME_URI . '/assets/fonts/inter.woff2') . '" crossorigin />' . "\n";
}
add_action('wp_head', 'wptravel_preload_resources', 1);

/**
 * Add preconnect for external resources
 */
function wptravel_preconnect_resources() {
    echo '<link rel="preconnect" href="https://fonts.googleapis.com" crossorigin />' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />' . "\n";
}
add_action('wp_head', 'wptravel_preconnect_resources', 1);

/**
 * Defer parsing of JavaScript
 */
function wptravel_defer_javascript($tag, $handle, $src) {
    // Skip admin pages
    if (is_admin()) {
        return $tag;
    }

    // List of scripts to defer (not async)
    $defer_scripts = ['wptravel-main', 'wptravel-rating'];

    if (in_array($handle, $defer_scripts)) {
        return str_replace(' src', ' defer src', $tag);
    }

    return $tag;
}
add_filter('script_loader_tag', 'wptravel_defer_javascript', 10, 3);

/**
 * Enable output buffering for HTML minification (optional)
 */
function wptravel_buffer_start() {
    if (!is_admin()) {
        ob_start('wptravel_minify_html');
    }
}

function wptravel_buffer_end() {
    if (!is_admin() && ob_get_length()) {
        ob_end_flush();
    }
}

function wptravel_minify_html($html) {
    // Simple HTML minification
    $search = [
        '/\>[^\S ]+/s',     // Strip whitespace after tags
        '/[^\S ]+\</s',     // Strip whitespace before tags
        '/(\s)+/s',         // Reduce multiple spaces to single space
        '/<!--(?!\s*(?:\[if [^\]]+]|<!|>))(?:(?!-->).)*-->/s' // Remove HTML comments
    ];

    $replace = [
        '>',
        '<',
        '\\1',
        ''
    ];

    $html = preg_replace($search, $replace, $html);

    return $html;
}

// Uncomment to enable HTML minification
// add_action('wp_loaded', 'wptravel_buffer_start');
// add_action('shutdown', 'wptravel_buffer_end');
