<?php

namespace App\Support;

use Composer\Script\Event;
use PharData;
use RuntimeException;

class DeploymentDependencies
{
    private const SHA256 = '18dbab60911a64e6e5c8bd5dde84895315c48f3d6c8d855bec9e9a646ee5cffb';

    public static function restore(Event $event): void
    {
        if (function_exists('proc_open')) {
            return;
        }

        $composer = $event->getComposer();
        $vendor = $composer->getConfig()->get('vendor-dir');
        if (is_file($vendor.'/composer/installed.json')) {
            return;
        }

        $archive = dirname(__DIR__, 2).'/bootstrap/dependencies.tar.gz';
        if (hash_file('sha256', $archive) !== self::SHA256) {
            throw new RuntimeException('Invalid deployment archive.');
        }

        (new PharData($archive))->extractTo($vendor, null, true);
        $composer->getRepositoryManager()->getLocalRepository()->reload();
    }
}
