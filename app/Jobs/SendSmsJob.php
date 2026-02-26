<?php

namespace App\Jobs;

use App\Models\SmsMessage;
use App\Services\SmsService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendSmsJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;
    public int $backoff = 60;

    public function __construct(private SmsMessage $smsMessage) {}

    public function handle(SmsService $smsService): void
    {
        $smsMessage = $this->smsMessage;
        $project = $smsMessage->project;

        try {
            $provider = $smsService->resolveProvider($project);
            $response = $provider->send($smsMessage->phone, $smsMessage->message);

            $smsMessage->update([
                'status'            => 'sent',
                'provider_response' => $response,
                'sent_at'           => now(),
            ]);
        } catch (\Exception $e) {
            $smsMessage->update([
                'status'            => 'failed',
                'provider_response' => ['error' => $e->getMessage()],
            ]);

            throw $e;
        }
    }

    public function failed(\Throwable $exception): void
    {
        $this->smsMessage->update([
            'status'            => 'failed',
            'provider_response' => ['error' => $exception->getMessage()],
        ]);
    }
}
