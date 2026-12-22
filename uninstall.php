<?php

/**
 * Remove the plugin's options, and the markings on images if the site asked
 * for that under Settings > Media.
 *
 * The markings are kept by default: they are a record of which images are
 * AI-generated, and deleting the plugin to reinstall it must not lose them.
 */

declare(strict_types=1);

if (! defined('WP_UNINSTALL_PLUGIN')) {
    exit;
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
