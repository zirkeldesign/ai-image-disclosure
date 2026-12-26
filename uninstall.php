<?php

/**
 * Remove the plugin's options on every site, and the markings on images of
 * each site that asked for that under Settings > Media.
 *
 * The markings are kept by default: they are a record of which images are
 * AI-generated, and deleting the plugin to reinstall it must not lose them.
 */

declare(strict_types=1);

if (! defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

foreach (is_multisite() ? get_sites(['fields' => 'ids', 'number' => 0]) : [0] as $aiid_site) {
    if ($aiid_site !== 0) {
        switch_to_blog((int) $aiid_site);
    }

    $aiid_delete_markings = get_option('aiid_delete_data') === '1';

    foreach (['aiid_label', 'aiid_position', 'aiid_detect', 'aiid_filename', 'aiid_alt', 'aiid_delete_data'] as $aiid_option) {
        delete_option($aiid_option);
    }

    if ($aiid_delete_markings) {
        foreach (['_aiid_generated', '_aiid_position', '_aiid_source'] as $aiid_key) {
            delete_metadata('post', 0, $aiid_key, '', true);
        }
    }

    if ($aiid_site !== 0) {
        restore_current_blog();
    }
}
