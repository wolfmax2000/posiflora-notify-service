<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

class NotificationRequest
{
    #[Assert\NotBlank]
    #[Assert\Email]
    public string $recipient;

    #[Assert\NotBlank]
    #[Assert\Email]
    public string $sender;

    #[Assert\NotBlank]
    #[Assert\Length(min: 1, max: 1000)]
    public string $message;
}