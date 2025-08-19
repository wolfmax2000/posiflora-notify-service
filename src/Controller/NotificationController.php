<?php

namespace App\Controller;

use App\Entity\Notification;
use App\Message\NotificationMessage;
use App\Repository\NotificationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/notifications')]
class NotificationController extends AbstractController
{
    #[Route('', name: 'notification_list', methods: ['GET'])]
    public function list(NotificationRepository $repository): JsonResponse
    {
        $notifications = $repository->findAllOrderedByDate();

        return $this->json([
            'data' => array_map(fn(Notification $n) => [
                'id' => $n->getId(),
                'recipient' => $n->getRecipient(),
                'sender' => $n->getSender(),
                'message' => $n->getMessage(),
                'created_at' => $n->getCreatedAt()->format('Y-m-d H:i:s'),
                'status' => $n->getStatus()
            ], $notifications)
        ]);
    }

    #[Route('', name: 'notification_create', methods: ['POST'])]
    public function create(
        Request $request,
        MessageBusInterface $messageBus
    ): JsonResponse {
        try {
            $data = json_decode($request->getContent(), true);

            // Валидация
            if (!isset($data['recipient']) || !filter_var($data['recipient'], FILTER_VALIDATE_EMAIL)) {
                return $this->json(['error' => 'Invalid recipient email'], Response::HTTP_BAD_REQUEST);
            }

            if (!isset($data['sender']) || !filter_var($data['sender'], FILTER_VALIDATE_EMAIL)) {
                return $this->json(['error' => 'Invalid sender email'], Response::HTTP_BAD_REQUEST);
            }

            if (!isset($data['message']) || empty(trim($data['message']))) {
                return $this->json(['error' => 'Message is required'], Response::HTTP_BAD_REQUEST);
            }

            // Отправляем в RabbitMQ (consumer сохранит в БД)
            $messageBus->dispatch(new NotificationMessage(
                $data['recipient'],
                $data['sender'],
                $data['message']
            ));

            return $this->json([
                'message' => 'Notification queued for processing',
                'status' => 'queued'
            ], Response::HTTP_ACCEPTED);

        } catch (\Exception $e) {
            return $this->json([
                'error' => 'Failed to queue notification',
                'message' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}