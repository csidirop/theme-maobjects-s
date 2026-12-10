<?php
namespace OmekaTheme\Helper;

use Laminas\View\Helper\AbstractHelper;

/**
 * Match native filter groups to their query entries, never to displayed values.
 * Groups can contain duplicate labels/values, so links follow their native order.
 * Unknown module filters remain visible without a potentially incorrect link.
 */
class SearchFilterRemoveLinks extends AbstractHelper
{
    // Optional propertyGroups maps a displayed row to all conditions removed with it.
    public function __invoke(array $query, array $filters, array $propertyGroups = [])
    {
        $view = $this->getView();
        $links = [];
        // The flag identifies native filters that render one value per ID.
        $fields = [
            'fulltext_search' => ['Search full-text', false],
            'search' => ['Search', false],
            'resource_class_id' => ['Class', true],
            'resource_template_id' => ['Template', true],
            'item_set_id' => ['In item set', true],
            'not_item_set_id' => ['Not in item set', true],
            'owner_id' => ['User', false],
            'site_id' => ['Site', false],
            'is_public' => ['Visibility', false],
            'has_media' => ['Media presence', false],
            'id' => ['ID', false],
        ];
        foreach ($fields as $key => [$label, $multiple]) {
            $label = $view->translate($label);
            if (!isset($filters[$label]) || !isset($query[$key]) || $query[$key] == null) {
                continue;
            }
            if ($multiple) {
                foreach ((array) $query[$key] as $index => $id) {
                    // Omeka omits nonnumeric IDs from these filter groups.
                    if (is_numeric($id)) {
                        $links[$label][] = $this->removeUrl($query, $key, is_array($query[$key]) ? $index : null);
                    }
                }
            } else {
                $links[$label][] = $this->removeUrl($query, $key);
            }
        }

        // These are Omeka's operator strings, including its negative/existence
        // operators. Rebuild only the group key; Omeka still renders the filter.
        $operators = [
            'eq' => 'is exactly',
            'neq' => 'is not exactly',
            'in' => 'contains',
            'nin' => 'does not contain',
            'sw' => 'starts with',
            'nsw' => 'does not start with',
            'ew' => 'ends with',
            'new' => 'does not end with',
            'res' => 'is resource with ID',
            'nres' => 'is not resource with ID',
            'ex' => 'has any value',
            'nex' => 'has no values',
            'dt' => 'has data type',
            'ndt' => 'does not have data type',
        ];
        $propertyLabels = [];
        $position = 0;
        foreach ((array) ($query['property'] ?? []) as $index => $row) {
            if (!is_array($row) || !is_scalar($row['property'] ?? null)
                || !isset($operators[$row['type'] ?? ''])
                || (empty($row['text']) && !in_array($row['type'], ['ex', 'nex'], true))
            ) {
                continue;
            }
            $propertyId = $row['property'];
            if (!$propertyId) {
                $propertyLabel = $view->translate('[Any property]');
            } else {
                if (!isset($propertyLabels[$propertyId])) {
                    $propertyQuery = is_numeric($propertyId) ? ['id' => $propertyId] : ['term' => $propertyId];
                    $property = $view->api()->searchOne('properties', $propertyQuery)->getContent();
                    $propertyLabels[$propertyId] = $view->translate($property ? $property->label() : 'Unknown property');
                }
                $propertyLabel = $propertyLabels[$propertyId];
            }
            $label = $propertyLabel . ' ' . $view->translate($operators[$row['type']]);
            if ($position++ > 0) {
                $label = $view->translate(($row['joiner'] ?? null) === 'or' ? 'OR' : 'AND') . ' ' . $label;
            }
            if (isset($filters[$label])) {
                $links[$label][] = $this->removeUrl($query, 'property', $propertyGroups[$index] ?? $index);
            }
        }
        return $links;
    }

    /**
     * Retain the current route (including collection scope) and every other
     * parameter. Restart pagination; reindex property rows for Advanced search.
     * A remaining first row's joiner is ignored by Omeka, as in native searches.
     */
    private function removeUrl(array $query, $key, $index = null)
    {
        if ($index === null) {
            unset($query[$key]);
        } else {
            // A displayed feature can represent two native property conditions.
            foreach ((array) $index as $entry) {
                unset($query[$key][$entry]);
            }
            if (!$query[$key]) {
                unset($query[$key]);
            } elseif ($key === 'property') {
                $query[$key] = array_values($query[$key]);
            }
        }
        unset($query['page']);
        // Use the requested path rather than an inferred route: collection
        // pages and module routes must remain in their original browse scope.
        $path = parse_url($this->getView()->serverUrl(true), PHP_URL_PATH);
        return $path . '?' . http_build_query($query, '', '&', PHP_QUERY_RFC3986);
    }
}
