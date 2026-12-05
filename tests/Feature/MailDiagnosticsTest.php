
<?php

namespace Tests\Feature;

use Tests\TestCase;

class MailDiagnosticsTest extends TestCase
{
    protected function configureMailers(): void
    {
        config([
            'mail.default' => 'array',
            'mail.from.address' => 'test@example.com',
            'mail.mailers' => [
                'array' => [
                    'transport' => 'array',
                ],
                'log' => [
                    'transport' => 'log',
                ],
            ],
        ]);
    }

    public function test_it_inspects_the_default_mailer(): void
    {
        $this->configureMailers();

        $this->artisan('mail:diagnose')
            ->expectsOutput('Mail Diagnostics')
            ->expectsOutput('Default Mailer: array')
            ->expectsOutput('Sender: test@example.com')
            ->assertSuccessful();
    }

    public function test_it_inspects_a_specific_mailer(): void
    {
        $this->configureMailers();

        $this->artisan('mail:diagnose', [
            '--mailer' => 'log',
        ])
            ->expectsOutput('Default Mailer: array')
            ->assertSuccessful();
    }

    public function test_it_rejects_an_unknown_mailer(): void
    {
        $this->configureMailers();

        $this->artisan('mail:diagnose', [
            '--mailer' => 'unknown',
        ])
            ->expectsOutput('Mailer [unknown] is not configured.')
            ->assertFailed();
    }

    public function test_it_requires_a_recipient_for_send_test(): void
    {
        $this->configureMailers();

        $this->artisan('mail:diagnose', [
            '--send-test' => true,
        ])
            ->expectsOutput(
                'Provide a recipient using --to=email@example.com.'
            )
            ->assertFailed();
    }

    public function test_it_rejects_an_invalid_recipient(): void
    {
        $this->configureMailers();

        $this->artisan('mail:diagnose', [
            '--send-test' => true,
            '--to' => 'invalid-email',
        ])
            ->expectsOutput('The recipient email address is invalid.')
            ->assertFailed();
    }
}
