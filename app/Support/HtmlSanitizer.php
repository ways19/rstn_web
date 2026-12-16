<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

class HtmlSanitizer
{
    /** @var array<int, string> */
    private const BLOCKED_WITH_CONTENT = [
        'script',
        'style',
        'iframe',
        'object',
        'embed',
        'applet',
        'form',
        'input',
        'button',
        'textarea',
        'select',
        'option',
        'meta',
        'link',
        'base',
        'svg',
        'math',
        'template',
    ];

    /** @var array<int, string> */
    private const ALLOWED_TAGS = [
        'p', 'br', 'b', 'strong', 'i', 'em', 'u', 's', 'del', 'ins',
        'ul', 'ol', 'li', 'a',
        'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        'blockquote', 'pre', 'code',
        'table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td', 'caption',
        'img', 'figure', 'figcaption', 'hr',
        'span', 'div', 'sup', 'sub', 'small', 'mark',
    ];

    /** @var array<string, array<int, string>> */
    private const ALLOWED_ATTRIBUTES = [
        '*' => ['class', 'title', 'dir', 'lang'],
        'a' => ['href', 'target', 'rel'],
        'img' => ['src', 'alt', 'width', 'height', 'loading'],
        'td' => ['colspan', 'rowspan', 'scope'],
        'th' => ['colspan', 'rowspan', 'scope'],
        'ol' => ['start', 'type'],
    ];

    /**
     * Sanitasi HTML dari CMS agar aman ditampilkan tanpa risiko Stored XSS.
     */
    public static function clean(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        $previousErrors = libxml_use_internal_errors(true);

        $dom = new DOMDocument('1.0', 'UTF-8');
        $wrapped = '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body>'.$html.'</body></html>';
        $dom->loadHTML($wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET);

        $body = $dom->getElementsByTagName('body')->item(0);

        if ($body === null) {
            libxml_clear_errors();
            libxml_use_internal_errors($previousErrors);

            return '';
        }

        self::sanitizeNode($body);

        $output = '';
        foreach ($body->childNodes as $child) {
            $output .= $dom->saveHTML($child);
        }

        libxml_clear_errors();
        libxml_use_internal_errors($previousErrors);

        return $output;
    }

    private static function sanitizeNode(DOMNode $node): void
    {
        $children = [];
        foreach ($node->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $child) {
            if ($child instanceof DOMElement) {
                $tag = strtolower($child->tagName);

                if (in_array($tag, self::BLOCKED_WITH_CONTENT, true)) {
                    $node->removeChild($child);

                    continue;
                }

                self::sanitizeNode($child);

                if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                    while ($child->firstChild !== null) {
                        $node->insertBefore($child->firstChild, $child);
                    }
                    $node->removeChild($child);

                    continue;
                }

                self::sanitizeAttributes($child, $tag);
            } elseif ($child->nodeType === XML_COMMENT_NODE) {
                $node->removeChild($child);
            }
        }
    }

    private static function sanitizeAttributes(DOMElement $element, string $tag): void
    {
        $allowed = array_merge(
            self::ALLOWED_ATTRIBUTES['*'],
            self::ALLOWED_ATTRIBUTES[$tag] ?? []
        );

        $attrNames = [];
        foreach ($element->attributes as $attr) {
            $attrNames[] = $attr->name;
        }

        foreach ($attrNames as $name) {
            $lowerName = strtolower($name);
            $value = $element->getAttribute($name);

            if (str_starts_with($lowerName, 'on') || ! in_array($lowerName, $allowed, true)) {
                $element->removeAttribute($name);

                continue;
            }

            if ($lowerName === 'href' && ! self::isSafeHref($value)) {
                $element->removeAttribute($name);

                continue;
            }

            if ($lowerName === 'src' && ! self::isSafeSrc($value)) {
                $element->removeAttribute($name);

                continue;
            }

            if ($lowerName === 'target' && ! in_array($value, ['_self', '_blank'], true)) {
                $element->removeAttribute($name);
            }
        }

        if ($tag === 'a' && $element->getAttribute('target') === '_blank') {
            $element->setAttribute('rel', 'noopener noreferrer');
        }
    }

    private static function isSafeHref(string $url): bool
    {
        $trimmed = trim(preg_replace('/[\x00-\x20]+/', '', $url) ?? '');

        if ($trimmed === '' || str_starts_with($trimmed, '#') || str_starts_with($trimmed, '/')) {
            return true;
        }

        $scheme = strtolower((string) parse_url($trimmed, PHP_URL_SCHEME));

        return in_array($scheme, ['http', 'https', 'mailto', 'tel'], true);
    }

    private static function isSafeSrc(string $url): bool
    {
        $trimmed = trim(preg_replace('/[\x00-\x20]+/', '', $url) ?? '');

        if ($trimmed === '' || str_starts_with($trimmed, '/')) {
            return true;
        }

        if (preg_match('/^data:image\/(png|jpe?g|gif|webp);base64,/i', $trimmed) === 1) {
            return true;
        }

        $scheme = strtolower((string) parse_url($trimmed, PHP_URL_SCHEME));

        return in_array($scheme, ['http', 'https'], true);
    }
}
