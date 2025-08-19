<?php

namespace App\MessageHandler;

use App\Entity\Notification;
use App\Message\NotificationMessage;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class NotificationMessageHandler
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    public function __invoke(NotificationMessage $message): void
    {
        $notification = new Notification();
        $notification->setRecipient($message->getRecipient());
        $notification->setSender($message->getSender());
        $notification->setMessage($message->getMessage());
        $notification->setStatus('processed');

        $this->entityManager->persist($notification);
        $this->entityManager->flush();
    }
}