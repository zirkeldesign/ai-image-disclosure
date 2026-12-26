<?php

declare(strict_types=1);

use ZirkelDesign\AiImageDisclosure\Settings;

if (! defined('WP_UNINSTALL_PLUGIN')) {
    define('WP_UNINSTALL_PLUGIN', 'zirkel-ai-image-disclosure/zirkel-ai-image-disclosure.php');
}

function aiid_run_uninstall(): void
{
    require dirname(__DIR__, 2).'/uninstall.php';
}

beforeEach(function (): void {
    aiid_reset_options();
    foreach ([Settings::LABEL, Settings::POSITION, Settings::DETECT, Settings::FILENAME, Settings::ALT] as $option) {
        update_option($option, '1');
    }
});

it('removes the settings but keeps the markings by default', function (): void {
    aiid_run_uninstall();

    expect($GLOBALS['__aiid_options'])->toBe([])
        ->and($GLOBALS['__aiid_deleted_meta'])->toBe([]);
});

it('removes the markings too when the site asked for it', function (): void {
    update_option(Settings::DELETE_DATA, '1');

    aiid_run_uninstall();

    expect($GLOBALS['__aiid_options'])->toBe([])
        ->and($GLOBALS['__aiid_deleted_meta'])->toBe(['post:_aiid_generated:all', 'post:_aiid_position:all', 'post:_aiid_source:all']);
});

it('keeps the markings when the switch was turned off again', function (): void {
    update_option(Settings::DELETE_DATA, '0');

    aiid_run_uninstall();

    expect($GLOBALS['__aiid_deleted_meta'])->toBe([]);
});

it('follows the choice of each site on a network', function (): void {
    $GLOBALS['__aiid_sites'] = [1, 2];
    $GLOBALS['__aiid_site_options'] = [1 => [Settings::LABEL => 'KI'], 2 => [Settings::LABEL => 'KI', Settings::DELETE_DATA => '1']];

    aiid_run_uninstall();

    expect($GLOBALS['__aiid_site_options'])->toBe([1 => [], 2 => []])
        ->and($GLOBALS['__aiid_deleted_meta'])->toBe(['2:post:_aiid_generated:all', '2:post:_aiid_position:all', '2:post:_aiid_source:all']);
});
