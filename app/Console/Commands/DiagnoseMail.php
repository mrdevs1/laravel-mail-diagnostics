
<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Throwable;

class DiagnoseMail extends Command
{
    protected $signature = 'mail:diagnose
                            {--mailer= : Inspect or test a specific mailer}
                            {--send-test : Send an actual test email}
                            {--to= : Recipient email address for the test}';

    protected $description = 'Diagnose Laravel mail configuration and delivery';

    public function handle(): int
    {
        $mailers = config('mail.mailers', []);
        $defaultMailer = config('mail.default');
        $selectedMailer = $this->option('mailer') ?: $defaultMailer;

        if (! array_key_exists($selectedMailer, $mailers)) {
            $this->error(
                "Mailer [{$selectedMailer}] is not configured."
            );

            return self::FAILURE;
        }

        if ($this->option('send-test') && ! $this->option('to')) {
            $this->error(
                'Provide a recipient using --to=email@example.com.'
            );

            return self::FAILURE;
        }

        $recipient = $this->option('to');

        if ($recipient && ! filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            $this->error('The recipient email address is invalid.');

            return self::FAILURE;
        }

        $this->info('Mail Diagnostics');
        $this->line("Default Mailer: {$defaultMailer}");

        $selectedConfiguration = $mailers[$selectedMailer];
        $transport = $selectedConfiguration['transport'] ?? 'unknown';

        $this->newLine();

        $this->table(
            ['Mailer', 'Transport', 'Status'],
            [[
                $selectedMailer,
                $transport,
                'Configured',
            ]]
        );

        $sender = config('mail.from.address');

        $this->line('Sender: ' . ($sender ?: 'Not configured'));

        if (! $this->option('send-test')) {
            $this->info('Mail configuration inspection completed.');

            return self::SUCCESS;
        }

        try {
            Mail::mailer($selectedMailer)->raw(
                'This is a Laravel mail diagnostics test message.',
                function ($message) use ($recipient, $selectedMailer) {
                    $message
                        ->to($recipient)
                        ->subject(
                            "Mail Diagnostics Test - {$selectedMailer}"
                        );
                }
            );

            $this->info(
                "Test email submitted successfully to {$recipient}."
            );

            return self::SUCCESS;
        } catch (Throwable $exception) {
            $this->error('Mail delivery test failed.');
            $this->line('Error: ' . $exception->getMessage());

            return self::FAILURE;
        }
    }
}
