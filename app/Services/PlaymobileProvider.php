<?php

namespace App\Services;

use App\Services\Contracts\SmsProviderInterface;

class PlaymobileProvider implements SmsProviderInterface
{
    public function __construct(private array $config = []) {}

    public function send(string $phone, string $message): array
    {
        return [
            'success'    => true,
            'message_id' => uniqid('playmobile_'),
            'status'     => 'sent',
        ];
    }
}
