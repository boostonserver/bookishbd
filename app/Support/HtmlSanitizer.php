<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Sanitizes rich-text HTML from ticket editors before persistence and rendering.
 */
class HtmlSanitizer
{
    /**
     * Allowed HTML tags for support ticket rich text content.
     *
     * @var array<int, string>
     */
    private const ALLOWED_TAGS = [
        'p', 'br', 'b', 'strong', 'i', 'em', 'u', 's', 'strike', 'del',
        'ul', 'ol', 'li', 'blockquote', 'pre', 'code',
        'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        'a', 'img', 'table', 'thead', 'tbody', 'tr', 'th', 'td',
        'hr', 'span', 'div',
    ];

    /**
     * Tags whose entire subtree must be removed.
     *
     * @var array<int, string>
     */
    private const STRIP_WITH_CONTENT = [
        'script', 'style', 'iframe', 'object', 'embed', 'applet',
        'form', 'input', 'button', 'textarea', 'select', 'option',
        'link', 'meta', 'base', 'svg', 'math',
    ];

    /**
     * Clean untrusted HTML while preserving safe formatting tags.
     */
    public static function clean(?string $html): string
    {
        $html = trim((string) $html);
        if ($html === '') {
            return '';
        }

        if (!class_exists(\DOMDocument::class)) {
            return nl2br(e(strip_tags($html)));
        }

        $previousState = libxml_use_internal_errors(true);
        $dom = new \DOMDocument('1.0', 'UTF-8');
        $wrapped = '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body><div id="__sanitizer_root__">' . $html . '</div></body></html>';

        $loaded = $dom->loadHTML(mb_convert_encoding($wrapped, 'HTML-ENTITIES', 'UTF-8'), LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previousState);

        if (!$loaded) {
            return nl2br(e(strip_tags($html)));
        }

        $root = $dom->getElementById('__sanitizer_root__');
        if (!$root) {
            return nl2br(e(strip_tags($html)));
        }

        self::sanitizeNode($root);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $dom->saveHTML($child);
        }

        return trim($output);
    }

    /**
     * Check if HTML contains meaningful visible text or an image.
     */
    public static function hasContent(?string $html): bool
    {
        $cleaned = self::clean($html);
        if ($cleaned === '') {
            return false;
        }

        if (preg_match('/<img\b/i', $cleaned) === 1) {
            return true;
        }

        $plain = html_entity_decode(strip_tags($cleaned), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $plain = preg_replace('/[\s\x{00A0}]+/u', '', $plain) ?? '';

        return $plain !== '';
    }

    /**
     * Convert HTML content into a clean single-line plain-text preview.
     */
    public static function plainText(?string $html, int $limit = 120): string
    {
        $decoded = html_entity_decode(strip_tags((string) $html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $normalized = trim(preg_replace('/\s+/u', ' ', $decoded) ?? '');

        return Str::limit($normalized, $limit);
    }

    /**
     * Recursively sanitize DOM child nodes.
     */
    private static function sanitizeNode(\DOMNode $node): void
    {
        $children = [];
        foreach ($node->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $child) {
            if ($child instanceof \DOMComment) {
                $node->removeChild($child);
                continue;
            }

            if (!$child instanceof \DOMElement) {
                continue;
            }

            $tag = strtolower($child->tagName);

            if (in_array($tag, self::STRIP_WITH_CONTENT, true)) {
                $node->removeChild($child);
                continue;
            }

            self::sanitizeNode($child);

            if (!in_array($tag, self::ALLOWED_TAGS, true)) {
                // Unwrap disallowed tag while keeping its sanitized children
                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);
                continue;
            }

            self::sanitizeAttributes($child, $tag);
        }
    }

    /**
     * Remove unsafe attributes and sanitize URLs on an allowed element.
     */
    private static function sanitizeAttributes(\DOMElement $element, string $tag): void
    {
        $allowedAttrs = match ($tag) {
            'a' => ['href', 'title', 'target', 'rel'],
            'img' => ['src', 'alt', 'title', 'width', 'height'],
            'th', 'td' => ['colspan', 'rowspan'],
            default => [],
        };

        $toRemove = [];
        foreach ($element->attributes as $attr) {
            $name = strtolower($attr->nodeName);
            if (str_starts_with($name, 'on') || !in_array($name, $allowedAttrs, true)) {
                $toRemove[] = $attr->nodeName;
            }
        }

        foreach ($toRemove as $attrName) {
            $element->removeAttribute($attrName);
        }

        if ($tag === 'a') {
            $href = trim($element->getAttribute('href'));
            if (!self::isSafeUrl($href)) {
                $element->removeAttribute('href');
            } else {
                $element->setAttribute('target', '_blank');
                $element->setAttribute('rel', 'noopener noreferrer nofollow');
            }
        }

        if ($tag === 'img') {
            $src = trim($element->getAttribute('src'));
            if (!self::isSafeImageSrc($src)) {
                $element->parentNode?->removeChild($element);
            }
        }
    }

    /**
     * Validate link URLs against safe schemes.
     */
    private static function isSafeUrl(string $url): bool
    {
        if ($url === '') {
            return false;
        }

        if (str_starts_with($url, '/') || str_starts_with($url, '#')) {
            return true;
        }

        return (bool) preg_match('/^(https?:|mailto:)/i', $url);
    }

    /**
     * Validate image sources (http/https/relative/safe raster data URI).
     */
    private static function isSafeImageSrc(string $src): bool
    {
        if ($src === '') {
            return false;
        }

        if (str_starts_with($src, '/')) {
            return true;
        }

        if (preg_match('/^https?:\/\//i', $src) === 1) {
            return true;
        }

        return (bool) preg_match('/^data:image\/(png|jpeg|jpg|gif|webp);base64,/i', $src);
    }
}
