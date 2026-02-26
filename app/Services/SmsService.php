<?php

namespace App\Services;

use App\Jobs\SendSmsJob;
use App\Models\Project;
use App\Models\SmsMessage;
use App\Services\Contracts\SmsProviderInterface;

class SmsService
{
    public function resolveProvider(Project $project): SmsProviderInterface
    {
        $config = $project->provider_config ?? [];

        return match ($project->provider) {
            'eskiz'      => new EskizProvider($config),
            'playmobile' => new PlaymobileProvider($config),
            default      => throw new \Exception("Unknown provider: {$project->provider}"),
        };
    }

    public function send(Project $project, array $phones, string $message): array
    {
        $results = [];

        foreach ($phones as $phone) {
            $sms = SmsMessage::create([
                'project_id' => $project->id,
                'phone'      => $phone,
                'message'    => $message,
                'status'     => 'pending',
            ]);

            SendSmsJob::dispatch($sms);

            $results[] = ['phone' => $phone, 'status' => 'pending'];
        }

        return $results;
    }
}
