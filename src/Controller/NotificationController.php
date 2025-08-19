<?php

namespace App\Controller;

use App\Dto\NotificationRequest;
use App\Entity\Notification;
use App\Message\NotificationMessage;
use App\Repository\NotificationRepository;
use App\Service\NotificationRequestValidator;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\SerializerInterface;

#[Route('/notifications')]
class NotificationController extends AbstractController
{
    private NotificationRequestValidator $validator;
    private SerializerInterface $serializer;

    public function __construct(NotificationRequestValidator $validator, SerializerInterface $serializer)
    {
        $this->validator = $validator;
        $this->serializer = $serializer;
    }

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

            // Валидация с использованием DTO
            $validationError = $this->validator->validate($data);
            if ($validationError !== null) {
                return $validationError;
            }

            // Создаем DTO объект
            $notificationRequest = new NotificationRequest();
            $notificationRequest->recipient = $data['recipient'];
            $notificationRequest->sender = $data['sender'];
            $notificationRequest->message = $data['message'];

            // Отправляем в RabbitMQ
            $messageBus->dispatch(new NotificationMessage(
                $notificationRequest->recipient,
                $notificationRequest->sender,
                $notificationRequest->message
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