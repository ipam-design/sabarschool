<?php

namespace App\Support;

/**
 * Minimal mail spy used by feature tests. Raw messages (Mail::raw) are not
 * tracked by Mail::fake(), so tests assert against this recorder instead.
 */
class MailRecorder
{
    /** @var array<int, array{to: array<int, string>, subject: string, body: string}> */
    public static array $messages = [];

    public static function reset(): void
    {
        static::$messages = [];
    }
}
