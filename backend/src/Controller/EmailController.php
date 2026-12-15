<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Routing\Attribute\Route;

final class EmailController extends AbstractController
{
    #[Route('/api/send', methods: ['POST'])]
    public function send(MailerInterface $mailer): JsonResponse
    {
        $email = (new Email())
            ->from('noreply@lehrerwunschliste.at')
            ->to('2135@htl.rennweg.at')
            ->subject('Test E-Mail - LWL')
            ->text('Dies ist eine Test E-Mail für das ITPÜ Projekt LWL');

        $mailer->send($email);

        return $this->json(['status' => 'sent']);
    }
}
