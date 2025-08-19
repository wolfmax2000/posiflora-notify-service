<?php

namespace App\Service;

use App\Dto\NotificationRequest;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class NotificationRequestValidator
{
    private ValidatorInterface $validator;

    public function __construct(ValidatorInterface $validator)
    {
        $this->validator = $validator;
    }

    public function validate(array $data): ?JsonResponse
    {
        $notificationRequest = new NotificationRequest();
        $notificationRequest->recipient = $data['recipient'] ?? '';
        $notificationRequest->sender = $data['sender'] ?? '';
        $notificationRequest->message = $data['message'] ?? '';

        $errors = $this->validator->validate($notificationRequest);

        if (count($errors) > 0) {
            $errorMessages = [];
            foreach ($errors as $error) {
                $errorMessages[] = $error->getMessage();
            }

            return new JsonResponse([
                'error' => 'Validation failed',
                'details' => $errorMessages
            ], Response::HTTP_BAD_REQUEST);
        }

        return null;
    }
}