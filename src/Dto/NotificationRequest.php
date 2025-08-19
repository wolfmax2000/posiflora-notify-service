<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

class NotificationRequest
{
    #[Assert\NotBlank(message: 'Recipient email is required')]
    #[Assert\Email(message: 'Invalid recipient email format')]
    public string $recipient;

    #[Assert\NotBlank(message: 'Sender email is required')]
    #[Assert\Email(message: 'Invalid sender email format')]
    public string $sender;

    #[Assert\NotBlank(message: 'Message is required')]
    #[Assert\Length(
        min: 1,
        max: 1000,
        minMessage: 'Message must be at least {{ limit }} characters long',
        maxMessage: 'Message cannot be longer than {{ limit }} characters'
    )]
    public string $message;
}