<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMXPath;

/**
 * Maakt WordPress/Elementor-HTML schoon: alleen de inhoud blijft over
 * (koppen, tekst, lijsten, links, afbeeldingen, tabellen en knoppen),
 * zonder de wrappers, classes en inline styling van Elementor.
 */
class HtmlCleaner
{
    /** Tags die we houden. Alle andere tags worden "uitgepakt" (de inhoud blijft staan). */
    private const KEEP = [
        'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'p', 'br', 'hr', 'ul', 'ol', 'li', 'a', 'img',
        'strong', 'b', 'em', 'i', 'blockquote', 'table', 'thead', 'tbody', 'tr', 'th', 'td',
        'figure', 'figcaption', 'details', 'summary', 'iframe',
    ];

    /** Tags die we inclusief inhoud verwijderen. */
    private const DROP = ['script', 'style', 'noscript', 'form', 'svg', 'button', 'input', 'select', 'textarea', 'label', 'link', 'meta'];

    /** Elementor/WooCommerce-onderdelen die we inclusief inhoud verwijderen (formulieren, zoekbalken, productlijsten). */
    private const DROP_CLASSES = [
        'elementor-form', 'elementor-widget-form', 'elementor-search-form', 'elementor-widget-search-form',
        'elementor-widget-nav-menu', 'elementor-widget-wc-', 'woocommerce', 'elementor-widget-woocommerce-',
        'elementor-widget-posts', 'elementor-widget-loop-grid', 'elementor-widget-shortcode', 'calendly-inline-widget',
        'elementor-screen-only', 'screen-reader-text', 'elementor-widget-spacer', 'elementor-widget-divider',
    ];

    public function __construct(private readonly string $siteUrl) {}

    public function clean(?string $html): string
    {
        if (blank($html)) {
            return '';
        }

        $doc = new DOMDocument;
        libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="UTF-8"><div id="__root">'.$html.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();

        $xpath = new DOMXPath($doc);
        $root = $doc->getElementById('__root');

        foreach (iterator_to_array($xpath->query('//*[@class]')) as $el) {
            /** @var DOMElement $el */
            if (! $el->parentNode) {
                continue;
            }
            $class = $el->getAttribute('class');
            foreach (self::DROP_CLASSES as $drop) {
                if (preg_match('/(^|\s)'.preg_quote($drop, '/').'/', $class)) {
                    $el->parentNode->removeChild($el);
                    continue 2;
                }
            }
            // Elementor-knop: <a class="elementor-button"><span>..tekst..</span></a> wordt een gewone knop.
            if ($el->nodeName === 'a' && str_contains($class, 'elementor-button')) {
                $el->setAttribute('data-button', '1');
            }
            // Oude Elementor-accordeon: titel wordt een <h3>.
            if (preg_match('/(^|\s)elementor-tab-title(\s|$)/', $class) && ! str_contains($class, 'elementor-tab-mobile-title')) {
                $this->rename($el, 'h3');
            } elseif (str_contains($class, 'elementor-tab-mobile-title')) {
                $el->parentNode->removeChild($el);
            }
        }

        $this->walk($root);

        $out = '';
        foreach (iterator_to_array($root->childNodes) as $child) {
            $out .= $doc->saveHTML($child);
        }

        return $this->tidy($out);
    }

    private function walk(DOMNode $node): void
    {
        foreach (iterator_to_array($node->childNodes) as $child) {
            if ($child->nodeType === XML_COMMENT_NODE) {
                $node->removeChild($child);

                continue;
            }
            if (! $child instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($child->nodeName);

            if (in_array($tag, self::DROP, true)) {
                $node->removeChild($child);

                continue;
            }

            $this->walk($child);

            // Lege links (bijv. rond de vragen van een Elementor-accordeon) uitpakken.
            $emptyLink = $tag === 'a' && in_array(trim($child->getAttribute('href')), ['', '#'], true);

            if ($emptyLink || ! in_array($tag, self::KEEP, true)) {
                // Uitpakken: kinderen op de plek van het element zetten.
                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);

                continue;
            }

            if ($tag === 'iframe' && ! preg_match('~(youtube\.com|youtube-nocookie\.com|player\.vimeo\.com|google\.com/maps)~', $child->getAttribute('src'))) {
                $node->removeChild($child);

                continue;
            }

            $this->cleanAttributes($child, $tag);
        }
    }

    private function cleanAttributes(DOMElement $el, string $tag): void
    {
        $isButton = $el->getAttribute('data-button') === '1';
        $src = $tag === 'img' ? ($el->getAttribute('data-src') ?: $el->getAttribute('src')) : null;

        $allowed = match ($tag) {
            'a' => ['href', 'target'],
            'img' => ['alt', 'width', 'height'],
            'td', 'th' => ['colspan', 'rowspan'],
            'iframe' => ['src', 'width', 'height', 'title', 'allowfullscreen'],
            'details' => ['open'],
            default => [],
        };

        foreach (iterator_to_array($el->attributes) as $attr) {
            if (! in_array($attr->name, $allowed, true)) {
                $el->removeAttribute($attr->name);
            }
        }

        if ($tag === 'img') {
            $el->setAttribute('src', $this->relativeUrl($src));
            $el->setAttribute('loading', 'lazy');
        }

        if ($tag === 'a') {
            $href = $this->relativeUrl($el->getAttribute('href'));
            $el->setAttribute('href', $href);
            if (str_starts_with($href, 'http')) {
                $el->setAttribute('rel', 'noopener');
            } else {
                $el->removeAttribute('target');
            }
            if ($isButton) {
                $el->setAttribute('class', 'btn btn-primary');
            }
        }
    }

    /** Links naar de eigen site worden relatief, zodat ze ook lokaal en na de verhuizing werken. */
    public function relativeUrl(?string $url): string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return '';
        }
        $host = preg_quote(preg_replace('~^https?://(www\.)?~', '', rtrim($this->siteUrl, '/')), '~');

        return preg_replace('~^https?://(www\.)?'.$host.'(?=/|$)~i', '', $url) ?: '/';
    }

    private function rename(DOMElement $el, string $tag): void
    {
        $new = $el->ownerDocument->createElement($tag);
        while ($el->firstChild) {
            $new->appendChild($el->firstChild);
        }
        $el->parentNode->replaceChild($new, $el);
    }

    private function tidy(string $html): string
    {
        $html = str_replace(["\u{00a0}", '&nbsp;'], ' ', $html);
        // Lege alinea's, koppen en lijstitems weg.
        $html = preg_replace('~<(p|h[1-6]|li|strong|em|b|i)>(\s|&nbsp;|<br>)*</\1>~u', '', $html);
        $html = preg_replace('~[ \t]*\n\s*~', "\n", $html);
        $html = preg_replace('~\n{2,}~', "\n", $html);

        return trim($html);
    }
}
