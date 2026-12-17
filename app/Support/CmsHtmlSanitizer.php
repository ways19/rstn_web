<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMXPath;
use RuntimeException;

class CmsHtmlSanitizer
{
    private const ALLOWED_ELEMENTS = [
        'a', 'blockquote', 'br', 'caption', 'code', 'del', 'div', 'em', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        'hr', 'i', 'img', 'ins', 'li', 'ol', 'p', 'pre', 's', 'span', 'strike', 'strong', 'sub', 'sup',
        'table', 'tbody', 'td', 'tfoot', 'th', 'thead', 'tr', 'u', 'ul',
    ];

    private const DROP_CONTENT_ELEMENTS = [
        'iframe', 'math', 'object', 'script', 'style', 'svg', 'template',
    ];

    private const ELEMENT_ATTRIBUTES = [
        'a' => ['href', 'target', 'title'],
        'img' => ['alt', 'height', 'src', 'title', 'width'],
        'li' => ['value'],
        'ol' => ['start', 'type'],
        'td' => ['colspan', 'rowspan'],
        'th' => ['colspan', 'rowspan', 'scope'],
    ];

    public function sanitize(?string $html): string
    {
        if ($html === null || $html === '') {
            return '';
        }

        $previousErrorMode = libxml_use_internal_errors(true);

        try {
            $document = new DOMDocument('1.0', 'UTF-8');
            $loaded = $document->loadHTML(
                '<!doctype html><html><head><meta charset="utf-8"></head><body><div id="cms-root">'.$html.'</div></body></html>',
                LIBXML_HTML_NODEFDTD | LIBXML_NONET,
            );

            if (!$loaded) {
                throw new RuntimeException('Unable to parse CMS HTML for sanitization.');
            }

            $root = (new DOMXPath($document))->query('//*[@id="cms-root"]')?->item(0);
            if (!$root) {
                throw new RuntimeException('Unable to locate the CMS HTML fragment after parsing.');
            }

            $this->sanitizeChildren($root);

            $result = '';
            foreach ($root->childNodes as $child) {
                $result .= $document->saveHTML($child);
            }

            return $result;
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previousErrorMode);
        }
    }

    private function sanitizeChildren(DOMNode $parent): void
    {
        foreach (iterator_to_array($parent->childNodes) as $child) {
            if (!$child instanceof DOMElement) {
                if ($child->nodeType === XML_COMMENT_NODE) {
                    $parent->removeChild($child);
                }

                continue;
            }

            $tag = strtolower($child->tagName);
            if (!in_array($tag, self::ALLOWED_ELEMENTS, true)) {
                if (in_array($tag, self::DROP_CONTENT_ELEMENTS, true)) {
                    $parent->removeChild($child);
                    continue;
                }

                $this->sanitizeChildren($child);
                while ($child->firstChild) {
                    $parent->insertBefore($child->firstChild, $child);
                }
                $parent->removeChild($child);
                continue;
            }

            $this->sanitizeChildren($child);
            $this->sanitizeAttributes($child, $tag);
        }
    }

    private function sanitizeAttributes(DOMElement $element, string $tag): void
    {
        $allowed = array_merge(['dir', 'lang', 'title'], self::ELEMENT_ATTRIBUTES[$tag] ?? []);

        foreach (iterator_to_array($element->attributes) as $attribute) {
            $name = strtolower($attribute->name);
            if (!in_array($name, $allowed, true)) {
                $element->removeAttributeNode($attribute);
                continue;
            }

            if (in_array($name, ['href', 'src'], true) && !$this->isSafeUrl($attribute->value, $name === 'src')) {
                $element->removeAttributeNode($attribute);
                continue;
            }

            if (in_array($name, ['width', 'height', 'colspan', 'rowspan', 'start', 'value'], true) &&
                !preg_match('/^\d{1,4}$/', $attribute->value)) {
                $element->removeAttributeNode($attribute);
            }
        }

        if ($tag === 'a') {
            if ($element->getAttribute('target') !== '_blank') {
                $element->removeAttribute('target');
                $element->removeAttribute('rel');
            } else {
                $element->setAttribute('rel', 'noopener noreferrer');
            }
        }
    }

    private function isSafeUrl(string $value, bool $isImage): bool
    {
        $value = trim($value);
        if ($value === '' || preg_match('/[\x00-\x20\x7f]/', $value) || str_starts_with($value, '//')) {
            return false;
        }

        $scheme = parse_url($value, PHP_URL_SCHEME);
        if ($scheme === null) {
            return true;
        }

        $allowedSchemes = $isImage ? ['https'] : ['http', 'https', 'mailto', 'tel'];

        return is_string($scheme) && in_array(strtolower($scheme), $allowedSchemes, true);
    }
}
