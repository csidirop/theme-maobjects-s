<?php
namespace OmekaTheme\Helper;

use Laminas\View\Helper\AbstractHelper;

/**
 * Render holdings links using Omeka's native property search.
 * Null delegates unrelated data types to the normal resource value renderer.
 * Only the value content is returned; the calling view retains language tags
 * and value annotations around it.
 */
class HoldingsValue extends AbstractHelper
{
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
        if (in_array($term, ['yido:institution', 'yido:place'], true)) {
            return $this->renderAuthorityValue($value, $term);
        }
        return null;
    }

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

    private function renderAuthorityValue($value, $term)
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
        $linkClass = 'yido:place' === $term ? 'holdings-place-link' : 'holdings-institution-link';
        $html = $this->browseLink($label, ['property' => [$filter]], $linkClass);
        // Keep HTTP(S) authority records separately accessible.
        $uri = $value->uri();
        if ($uri && preg_match('~^https?://~i', $uri)) {
            $escape = $view->plugin('escapeHtml');
            $authorityLabel = $escape(sprintf($view->translate('Authority record for %s'), $label));
            $html .= sprintf(
                ' <a class="holdings-authority-link" href="%s" aria-label="%s" title="%s">&#8599;</a>',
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
