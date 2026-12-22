<?php

declare(strict_types=1);

require_once dirname(__DIR__).'/vendor/autoload.php';

/*
 * Minimal WordPress stubs for the parts of the plugin that are pure logic
 * (detection, positions, settings). Rendering is checked in a real install.
 */

if (! function_exists('__')) {
    function __(string $text, string $domain = 'default'): string
    {
        return $text;
    }
}

if (! function_exists('get_option')) {
    function get_option(string $name, mixed $default = false): mixed
    {
        return $GLOBALS['__aiid_options'][$name] ?? $default;
    }
}

if (! function_exists('update_option')) {
    function update_option(string $name, mixed $value): bool
    {
        $GLOBALS['__aiid_options'][$name] = $value;

        return true;
    }
}

if (! function_exists('delete_option')) {
    function delete_option(string $name): bool
    {
        unset($GLOBALS['__aiid_options'][$name]);

        return true;
    }
}

if (! function_exists('delete_metadata')) {
    /** Test stub. Records "type:key" of each delete-all call. */
    function delete_metadata(string $type, int $objectId, string $key, mixed $value = '', bool $deleteAll = false): bool
    {
        $GLOBALS['__aiid_deleted_meta'][] = $type.':'.$key.($deleteAll ? ':all' : '');

        return true;
    }
}

function aiid_reset_options(): void
{
    $GLOBALS['__aiid_options'] = [];
    $GLOBALS['__aiid_deleted_meta'] = [];
}
