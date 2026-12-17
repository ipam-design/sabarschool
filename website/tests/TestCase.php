<?php

namespace Tests;

use App\Support\MailRecorder;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Mail;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        MailRecorder::reset();

        // Record instead of delivering: the app sends raw messages, which
        // Mail::fake() does not capture.
        Mail::extend('array', function () {
            return new class implements \Symfony\Component\Mailer\Transport\TransportInterface {
                public function send(\Symfony\Component\Mime\RawMessage $message, ?\Symfony\Component\Mailer\Envelope $envelope = null): ?\Symfony\Component\Mailer\SentMessage
                {
                    MailRecorder::$messages[] = ['raw' => $message->toString()];

                    return null;
                }

                public function __toString(): string
                {
                    return 'test-recorder';
                }
            };
        });
        config(['mail.default' => 'array']);
        Mail::forgetMailers();
    }
}
