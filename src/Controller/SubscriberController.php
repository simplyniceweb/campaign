<?php

namespace App\Controller;

use App\Entity\User;
use App\Entity\Subscriber;
use App\Form\SubscriberType;
use App\Repository\SubscriberRepository;
use App\Service\UnsubscribeTokenService;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[Route('/user/subscriber')]
final class SubscriberController extends AbstractController
{
    public function __construct(
        private User $user,
        private Security $security,
        private UnsubscribeTokenService $unsubscribeTokenService,
    ) {
        /** @var \App\Entity\User $user */
        $this->user = $this->security->getUser();
    }
    
    #[Route(name: 'app_subscriber_index', methods: ['GET'])]
    public function index(SubscriberRepository $subscriberRepository, PaginatorInterface $paginator, Request $request): Response
    {
        $client = $this->user->getClient();

        $query = $subscriberRepository->createQueryBuilder('s')
            ->where('s.client = :client')
            ->setParameter('client', $client)
            ->getQuery();

        $subscribers = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1),
            10
        );

        return $this->render('subscriber/index.html.twig', [
            'subscribers' => $subscribers,
        ]);
    }

    #[Route('/search', name: 'subscriber_search', methods: ['GET'])]
    public function searchSubscriber(Request $request, SubscriberRepository $subscriberRepository): JsonResponse
    {
        $term = $request->query->get('term', '');

        $client = $this->user->getClient();

        $subscribers = $subscriberRepository->createQueryBuilder('s')
            ->where('s.client = :client')
            ->andWhere('s.email LIKE :term')
            ->setParameter('client', $client)
            ->setParameter('term', '%'.$term.'%')
            ->setMaxResults(10)
            ->getQuery()
            ->getResult();

        $results = [];
        $duplicate = [];
        foreach ($subscribers as $subscriber) {
            $email = $subscriber->getEmail();

            if (in_array($email, $duplicate, true)) {
                continue;
            }

            $duplicate[] = $email;

            $results[] = [
                'id' => $subscriber->getId(),
                'text' => $email,
            ];
        }

        return new JsonResponse(['results' => $results]);
    }

    #[Route('/new', name: 'app_subscriber_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $subscriber = new Subscriber();
        $form = $this->createForm(SubscriberType::class, $subscriber);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $subscriber->setUnsubscribeToken($this->unsubscribeTokenService->generateUnsubscribeToken($subscriber->getId()));
            $subscriber->setCreatedAt(new \DateTimeImmutable());
            $subscriber->setViewStatus(5);
            $subscriber->setClient($this->user->getClient());
            $entityManager->persist($subscriber);
            $entityManager->flush();

            return $this->redirectToRoute('app_subscriber_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('subscriber/new.html.twig', [
            'subscriber' => $subscriber,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_subscriber_show', methods: ['GET'])]
    public function show(Subscriber $subscriber): Response
    {
        return $this->render('subscriber/show.html.twig', [
            'subscriber' => $subscriber,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_subscriber_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Subscriber $subscriber, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(SubscriberType::class, $subscriber);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $subscriber->setViewStatus(5);
            $subscriber->setUpdatedAt(new \DateTimeImmutable());
            $entityManager->flush();

            return $this->redirectToRoute('app_subscriber_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('subscriber/edit.html.twig', [
            'subscriber' => $subscriber,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_subscriber_delete', methods: ['POST'])]
    public function delete(Request $request, Subscriber $subscriber, EntityManagerInterface $entityManager): Response
    {

        if ($this->isCsrfTokenValid('delete'.$subscriber->getId(), $request->getPayload()->getString('_token'))) {
            $subscriber->setViewStatus(1);
            $subscriber->setUpdatedAt(new \DateTimeImmutable());
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_subscriber_index', [], Response::HTTP_SEE_OTHER);
    }
}
