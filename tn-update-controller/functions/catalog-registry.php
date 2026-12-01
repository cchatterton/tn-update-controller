<?php
if (!defined('ABSPATH')) { exit; }

define('TNUC_REGISTRY_URL', 'https://raw.githubusercontent.com/cchatterton/tn-update-controller/main/catalogue-registry.json');

function tnuc_catalog_registry(): array {
    $stored = tnuc_get('catalog_registry');
    $bundled = json_decode((string) file_get_contents(TNUC_DIR . 'data/catalogue-registry.json'), true);
    if (is_array($stored) && ($stored['schema'] ?? null) === 1 && (int) ($stored['revision'] ?? 0) >= (int) ($bundled['revision'] ?? 0)) { return $stored; }
    return is_array($bundled) ? $bundled : ['schema' => 1, 'catalogs' => []];
}

function tnuc_catalog_selection(): array {
    $selected = tnuc_get('catalog_selection', null);
    if ($selected === null) { return tnuc_default_catalog_selection(); }
    $selected = is_array($selected) ? array_values($selected) : [];
    $catalogs = tnuc_catalogs();
    foreach ($selected as $id) { if (($catalogs[$id]['collection'] ?? '') === 'techn' && isset($catalogs[$id]['plugins']['tn-update-controller'])) { return $selected; } }
    return array_values(array_unique(array_merge(tnuc_default_catalog_selection(), $selected)));
}

/** An active AlphaSys controller owns its own catalogue and update actions. */
function tnuc_as_controller_active(): bool {
    return defined('ASUC_VERSION') && function_exists('asuc_available') && asuc_available();
}

function tnuc_effective_catalog_selection(): array {
    $selected = tnuc_catalog_selection();
    if (!tnuc_as_controller_active()) { return $selected; }
    $catalogs = tnuc_catalogs();
    return array_values(array_filter($selected, static function ($id) use ($catalogs) {
        return ($catalogs[$id]['collection'] ?? '') !== 'alphasys';
    }));
}

function tnuc_selected_catalogs(string $collection = ''): array {
    $catalogs = tnuc_catalogs(); $selected = [];
    foreach (tnuc_effective_catalog_selection() as $id) {
        if (isset($catalogs[$id]) && ($collection === '' || $catalogs[$id]['collection'] === $collection)) { $selected[$id] = $catalogs[$id]; }
    }
    return $selected;
}

function tnuc_collection_name(string $collection, array $catalogs = []): string {
    if (!$catalogs) { $catalogs = tnuc_catalogs(); }
    foreach ($catalogs as $catalog) {
        if ($catalog['collection'] === $collection) {
            return preg_replace('/\s+' . preg_quote((string) $catalog['release'], '/') . '$/D', '', $catalog['name']);
        }
    }
    return ucfirst($collection);
}

function tnuc_selected_collections(): array {
    $catalogs = tnuc_catalogs(); $selected = tnuc_effective_catalog_selection(); $collections = [];
    foreach ($catalogs as $id => $catalog) {
        if (in_array($id, $selected, true)) { $collections[$catalog['collection']] = tnuc_collection_name($catalog['collection'], $catalogs); }
    }
    return $collections;
}

function tnuc_default_catalog_selection(): array {
    $latest = null;
    foreach (tnuc_catalogs() as $catalog) {
        if ($catalog['collection'] !== 'techn' || $catalog['status'] !== 'current') { continue; }
        if ($latest === null || (int) $catalog['release'] > (int) $latest['release']) { $latest = $catalog; }
    }
    return $latest ? [$latest['id']] : [];
}

function tnuc_migrate_catalog_selection(): void {
    if (!tnuc_get('catalog_list_migrated', false)) {
        $stored = tnuc_get('catalog_selection', null);
        if ($stored === null || ($stored === [] && !tnuc_get('catalog_menu_migrated', false))) { $stored = tnuc_default_catalog_selection(); }
        tnuc_put('catalog_selection', is_array($stored) ? array_values($stored) : []);
        tnuc_put('catalog_list_migrated', true);
    }
    if (!tnuc_get('collection_techn_required', false)) {
        tnuc_put('catalog_selection', tnuc_catalog_selection());
        tnuc_put('collection_techn_required', true);
    }
}

function tnuc_catalog_registry_validate($candidate) {
    if (!is_array($candidate) || ($candidate['schema'] ?? null) !== 1 || !is_array($candidate['catalogs'] ?? null) || count($candidate['catalogs']) > 30) {
        return new WP_Error('registry_schema', 'The catalog registry is invalid.');
    }
    $revision = $candidate['revision'] ?? 0;
    if (!is_int($revision) || $revision < 0) { return new WP_Error('registry_revision', 'The catalog registry revision is invalid.'); }
    $catalogs = []; $ids = [];
    foreach ($candidate['catalogs'] as $catalog) {
        if (!is_array($catalog)) { return new WP_Error('registry_catalog', 'A catalog entry is invalid.'); }
        $id = $catalog['id'] ?? ''; $collection = $catalog['collection'] ?? ''; $release = $catalog['release'] ?? ($catalog['year'] ?? '');
        if (!is_string($id) || !is_string($collection) || !preg_match('/^[a-z][a-z0-9-]*$/D', $collection) || !preg_match('/^[a-z][a-z0-9-]*-\d{2}$/D', $id) || !preg_match('/^\d{2}$/D', (string) $release) || (isset($catalog['year']) && $catalog['year'] !== $release) || $id !== $collection . '-' . $release || isset($catalogs[$id]) || !in_array($catalog['status'] ?? '', ['current', 'supported', 'archive_planned', 'archived'], true) || !is_array($catalog['plugins'] ?? null) || count($catalog['plugins']) > 200) {
            return new WP_Error('registry_catalog', 'A catalog entry is invalid.');
        }
        $catalog['release'] = $release;
        unset($catalog['year']);
        $catalog['name'] = sanitize_text_field((string) ($catalog['name'] ?? ucfirst($collection)));
        $catalog['notice'] = sanitize_textarea_field((string) ($catalog['notice'] ?? ''));
        $date = (string) ($catalog['last_updated'] ?? '');
        if ($date !== '' && (!preg_match('/^\d{4}-\d{2}-\d{2}$/D', $date) || !checkdate((int) substr($date, 5, 2), (int) substr($date, 8, 2), (int) substr($date, 0, 4)))) {
            return new WP_Error('registry_date', 'A catalog last updated date is invalid.');
        }
        $catalog['last_updated'] = $date;
        if (!isset($catalog['type'])) {
            $catalog['type'] = in_array('mirror', array_column($catalog['plugins'], 'source'), true) ? 'mirrored' : 'hosted';
        }
        if (!in_array($catalog['type'], ['hosted', 'mirrored'], true)) { return new WP_Error('registry_type', 'A catalog type is invalid.'); }
        $plugins = []; $files = [];
        foreach ($catalog['plugins'] as $plugin) {
            if (!is_array($plugin) || !is_string($plugin['id'] ?? null) || !preg_match('/^[A-Za-z0-9][A-Za-z0-9_-]*$/D', $plugin['id']) || isset($plugins[$plugin['id']])) {
                return new WP_Error('registry_plugin', 'A catalog contains an invalid or duplicate plugin.');
            }
            $source = $plugin['source'] ?? '';
            if ($source === 'github') {
                $feed = $plugin['feed'] ?? $collection;
                $reviewed = $collection === 'techn' ? (tnuc_bundled_registry()[$plugin['id']] ?? []) : [];
                $regular = is_string($plugin['slug'] ?? null) && preg_match('/^[a-z0-9][a-z0-9-]*$/D', $plugin['slug']) && ($plugin['asset'] ?? '') === $plugin['slug'] . '.zip' && ($plugin['file'] ?? '') === $plugin['slug'] . '/' . $plugin['slug'] . '.php';
                $exception = $reviewed && ($plugin['slug'] ?? '') === ($reviewed['slug'] ?? null) && ($plugin['file'] ?? '') === ($reviewed['file'] ?? null) && ($plugin['asset'] ?? '') === ($reviewed['asset'] ?? null);
                if (!in_array($feed, ['techn', 'alphasys'], true) || ($collection === 'fusion' && !isset($plugin['feed'])) || ($plugin['owner'] ?? '') !== 'cchatterton' || ($plugin['author'] ?? '') !== ($feed === 'techn' ? 'Techn' : 'AlphaSys') || !is_string($plugin['repo'] ?? null) || !preg_match('/^[A-Za-z0-9][A-Za-z0-9_.-]*$/D', $plugin['repo']) || (!$regular && !$exception)) {
                    return new WP_Error('registry_identity', 'A GitHub plugin identity is invalid.');
                }
            } elseif ($source === 'mirror' || $source === 'native') {
                if (!in_array($plugin['native_source'] ?? '', ['wordpress.org', 'vendor', 'github'], true) || !is_string($plugin['name'] ?? null)) {
                    return new WP_Error('registry_identity', 'A catalog plugin identity is invalid.');
                }
                if (isset($plugin['slug']) && !preg_match('/^[a-z0-9][a-z0-9-]*$/D', (string) $plugin['slug'])) {
                    return new WP_Error('registry_identity', 'A Fusion plugin slug is invalid.');
                }
            } else { return new WP_Error('registry_source', 'A catalog package source is not supported.'); }
            $file = (string) ($plugin['file'] ?? $plugin['slug'] ?? strtolower($plugin['name'] ?? ''));
            if ($file === '' || isset($files[$file])) { return new WP_Error('registry_identity', 'A catalog has conflicting plugin identities.'); }
            $files[$file] = true;
            $plugin['name'] = sanitize_text_field((string) ($plugin['name'] ?? $plugin['id']));
            $plugin['description'] = sanitize_text_field((string) ($plugin['description'] ?? ''));
            $plugin['role'] = sanitize_text_field((string) ($plugin['role'] ?? ''));
            $plugins[$plugin['id']] = $plugin;
        }
        $catalog['plugins'] = $plugins;
        $catalogs[$id] = $catalog;
        $ids[$collection][] = $id;
    }
    if (!$catalogs) { return new WP_Error('registry_empty', 'No catalogs were published.'); }
    return ['schema' => 1, 'revision' => $revision, 'catalogs' => $catalogs];
}

function tnuc_catalogs(): array {
    $validated = tnuc_catalog_registry_validate(tnuc_catalog_registry());
    return is_wp_error($validated) ? [] : $validated['catalogs'];
}

function tnuc_save_catalog_selection(array $input) {
    if (!tnuc_authorised() || !current_user_can(is_multisite() ? 'manage_network_options' : 'manage_options')) { return new WP_Error('permission', 'You cannot change catalog subscriptions.'); }
    $catalogs = tnuc_catalogs(); $selected = [];
    foreach ($input as $id) {
        if (!is_string($id) || !isset($catalogs[$id])) { return new WP_Error('selection', 'An unknown catalog was selected.'); }
        if (in_array($id, $selected, true)) { return new WP_Error('selection', 'A catalog was selected twice.'); }
        if ($catalogs[$id]['status'] === 'archived' && !in_array($id, tnuc_catalog_selection(), true)) { return new WP_Error('selection', 'Archived catalogs cannot be newly selected.'); }
        $selected[] = $id;
    }
    $has_techn = false;
    foreach ($selected as $id) { if ($catalogs[$id]['collection'] === 'techn' && isset($catalogs[$id]['plugins']['tn-update-controller'])) { $has_techn = true; break; } }
    if (!$has_techn) { return new WP_Error('selection', 'Select at least one Techn release to keep the controller available for updates.'); }
    tnuc_put('catalog_selection', $selected);
    return ['message' => 'Collection releases saved. Check for updates to refresh the selected collections.'];
}

function tnuc_catalog_registry_refresh() {
    $url = add_query_arg('check', wp_generate_uuid4(), TNUC_REGISTRY_URL);
    $response = wp_safe_remote_get($url, ['timeout' => 10, 'redirection' => 0, 'limit_response_size' => 1048576, 'headers' => ['Accept' => 'application/json', 'Cache-Control' => 'no-cache']]);
    if (is_wp_error($response) || wp_remote_retrieve_response_code($response) !== 200) { return new WP_Error('registry_download', 'The catalog registry could not be checked. Previous subscriptions are retained.'); }
    $validated = tnuc_catalog_registry_validate(json_decode((string) wp_remote_retrieve_body($response), true));
    if (is_wp_error($validated)) { return $validated; }
    tnuc_put('catalog_registry', $validated);
    return $validated;
}
