<?php
namespace OmekaTheme\Helper;

use Laminas\View\Helper\AbstractHelper;

/**
 * Render selected metadata links using Omeka's native property search.
 * Null delegates unrelated data types to the normal resource value renderer.
 * Only the value content is returned; the calling view retains language tags
 * and value annotations around it.
 */
class MetadataBrowseValue extends AbstractHelper
{
    // Keep searches role-specific: a publication place does not search holdings
    // or creation places. Other properties retain Omeka's default rendering.
    private const BROWSE_PROPERTIES = [
        'yido:institution' => 'holdings-institution-link',
        'yido:place' => 'holdings-place-link',
        'yido:placeOfPublication' => 'metadata-publication-place-link',
        'yido:placeOfCreation' => 'metadata-creation-place-link',
        'yido:publisher' => 'metadata-publisher-link',
        'yido:publisherYiddish' => 'metadata-publisher-link',
        'yido:compiler' => 'metadata-compiler-link',
        'yido:compilerYiddish' => 'metadata-compiler-link',
        'yido:redactor' => 'metadata-editor-link',
        'yido:redactorYiddish' => 'metadata-editor-link',
        'dcterms:creator' => 'metadata-creator-link',
        'yido:creator' => 'metadata-creator-link',
        'yido:creatorYiddish' => 'metadata-creator-link',
        'yido:author' => 'metadata-author-link',
        'yido:authorYiddish' => 'metadata-author-link',
    ];

    /**
     * A paired holdings row supplies $holdingInstitution. Without that context,
     * shelfmarks can use a sole institution on the resource as a fallback.
     *
     * @return string|null Escaped HTML, or null to keep the default renderer.
     */
    public function __invoke($value, $holdingInstitution = null)
    {
        $term = $value->property()->term();
        if ('yido:callNumber' === $term && 'literal' === $value->type()) {
            return $this->renderShelfmarks($value, $holdingInstitution);
        }
        if (isset(self::BROWSE_PROPERTIES[$term])) {
            return $this->renderAuthorityValue($value, self::BROWSE_PROPERTIES[$term]);
        }
        return null;
    }

    /**
     * Link the complete saved shelfmark field together with its institution.
     * Use the paired row's institution, or the resource's sole institution as
     * a fallback. Missing or ambiguous context leaves escaped plain text.
     * Line breaks are preserved for display; individual lines are not searched.
     *
     * @return string Escaped HTML, with a browse link when context permits.
     */
    private function renderShelfmarks($value, $holdingInstitution)
    {
        $text = (string) $value->value();
        if (!$holdingInstitution) {
            // The separate-list fallback can safely use a sole institution.
            $institutions = $value->resource()->value('yido:institution', ['all' => true]);
            $holdingInstitution = count($institutions) === 1 ? reset($institutions) : null;
        }
        $institutionFilter = $holdingInstitution ? $this->propertyFilter($holdingInstitution) : null;
        if (trim($text) === '' || !$institutionFilter || trim($institutionFilter['text']) === '') {
            return nl2br($this->getView()->escapeHtml($text), false);
        }
        // Native equality compares the whole saved field, including internal
        // newlines. The institution condition is applied at item level.
        // Omeka trims search input, so saved trailing newlines can miss matches.
        $query = ['property' => [$this->propertyFilter($value), $institutionFilter]];
        return $this->browseLink($text, $query, 'holdings-shelfmark-link', true);
    }

    /**
     * Search linked resources by ID and authority-backed values by URI.
     * Values without either link fall back to their stored literal text.
     */
    private function propertyFilter($value)
    {
        $linkedResource = $value->valueResource();
        return [
            'property' => $value->property()->id(),
            'type' => $linkedResource ? 'res' : 'eq',
            'text' => $linkedResource ? (string) $linkedResource->id() : ($value->uri() ?: (string) $value->value()),
        ];
    }

    /**
     * Link a supported metadata value to matches within the same property.
     * Show the linked resource's localized title, stored label, or search text.
     * An HTTP(S) authority URI gets a separate arrow beside the browse link.
     *
     * @return string|null Escaped HTML, or null when the search text is blank.
     */
    private function renderAuthorityValue($value, $linkClass)
    {
        $view = $this->getView();
        $filter = $this->propertyFilter($value);
        if (trim($filter['text']) === '') {
            return null;
        }
        $linkedResource = $value->valueResource();
        $label = $linkedResource
            ? $linkedResource->displayTitle(null, $view->lang())
            : ($value->value() ?: $filter['text']);
        $html = $this->browseLink($label, ['property' => [$filter]], $linkClass);
        // Keep HTTP(S) authority records separately accessible.
        $uri = $value->uri();
        if ($uri && preg_match('~^https?://~i', $uri)) {
            $escape = $view->plugin('escapeHtml');
            $authorityLabel = $escape(sprintf($view->translate('Authority record for %s'), $label));
            $html .= sprintf(
                ' <a class="metadata-authority-link" href="%s" aria-label="%s" title="%s">&#8599;</a>',
                $escape($uri), $authorityLabel, $authorityLabel
            );
        }
        return $html;
    }

    /**
     * Keep the current site route and escape text before adding display-only
     * line breaks. Multiline formatting never changes the search query.
     */
    private function browseLink($label, array $query, $class, $multiline = false)
    {
        $view = $this->getView();
        $escape = $view->plugin('escapeHtml');
        $url = $view->url('site/resource', [
            'controller' => 'item',
            'action' => 'browse',
        ], ['query' => $query], true);
        $label = $escape($label);
        return sprintf('<a class="%s" href="%s">%s</a>', $class, $escape($url), $multiline ? nl2br($label, false) : $label);
    }
}
