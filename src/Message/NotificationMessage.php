<?php

namespace App\Message;

class NotificationMessage
{
    public function __construct(
        private string $recipient,
        private string $sender,
        private string $message
    ) {
    }

    public function getRecipient(): string
    {
        return $this->recipient;
    }

    public function getSender(): string
    {
        return $this->sender;
    }

    public function getMessage(): string
    {
        return $this->message;
    }
}