<?php

namespace App\Controller;

use App\Entity\User;
use DateTimeImmutable;
use App\Entity\Language;
use App\Entity\Subscriber;
use App\Entity\MailingList;
use App\Form\MailingListType;
use App\Form\ImportSubscriberType;
use App\Service\UnsubscribeTokenService;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\MailingListRepository;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\SluggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\Exception\FileException;

#[Route('/mailing/list')]
final class MailingListController extends AbstractController
{
    public function __construct(
        private User $user,
        private Security $security,
        private SluggerInterface $slugger,
        private UnsubscribeTokenService $unsubscribeTokenService,
    ) {
        /** @var \App\Entity\User $user */
        $this->user = $this->security->getUser();
    }

    #[Route(name: 'app_mailing_list_index', methods: ['GET'])]
    public function index(MailingListRepository $mailingListRepository): Response
    {
        $client = $this->user->getClient();
        $mailingLists = $mailingListRepository->findBy(['client' => $client, 'viewStatus' => 5]);
        
        return $this->render('mailing_list/index.html.twig', [
            'mailing_lists' => $mailingLists,
        ]);
    }

    #[Route('/new', name: 'app_mailing_list_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $mailingList = new MailingList();

        $client = $this->user->getClient();

        $form = $this->createForm(MailingListType::class, $mailingList, [
            'client' => $client,
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $mailingList->setClient($client);
            $mailingList->setCreatedAt(new \DateTimeImmutable());

            $entityManager->persist($mailingList);

            // manually handle the subscriber addition
            $subscribers = $form->get('subscriber')->getData();
            if ($subscribers !== null) {
                foreach ($subscribers as $subscriber) {
                    $mailingList->addSubscriber($subscriber);
                }
            }
            $entityManager->flush();

            $file = $form->get('file')->getData();
            $status = $this->importSubscribersFromCsv($file, $this->slugger, $mailingList, $entityManager);
            $this->addFlash($status['status'], $status['message']);

            return $this->redirectToRoute('app_mailing_list_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('mailing_list/new.html.twig', [
            'mailing_list' => $mailingList,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_mailing_list_show', methods: ['GET'])]
    public function show(MailingList $mailingList): Response
    {
        $this->denyAccessUnlessGranted('LIST_VIEW', $mailingList);

        return $this->render('mailing_list/show.html.twig', [
            'mailing_list' => $mailingList,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_mailing_list_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, MailingList $mailingList, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('LIST_EDIT', $mailingList);

        $client = $this->user->getClient();

        $form = $this->createForm(MailingListType::class, $mailingList, [
            'client' => $client,
        ]);
        
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // manually handle the subscriber addition
            $subscribers = $form->get('subscriber')->getData();
            if ($subscribers !== null) {
                foreach ($subscribers as $subscriber) {
                    $mailingList->addSubscriber($subscriber);
                }
            }

            $mailingList->setUpdatedAt(new \DateTimeImmutable());
            $entityManager->flush();

            $file = $form->get('file')->getData();
            $status = $this->importSubscribersFromCsv($file, $this->slugger, $mailingList, $entityManager);
            $this->addFlash($status['status'], $status['message']);

            return $this->redirectToRoute('app_mailing_list_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('mailing_list/edit.html.twig', [
            'mailing_list' => $mailingList,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_mailing_list_delete', methods: ['POST'])]
    public function delete(Request $request, MailingList $mailingList, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('LIST_EDIT', $mailingList);

        if ($this->isCsrfTokenValid('delete'.$mailingList->getId(), $request->getPayload()->getString('_token'))) {
            $mailingList->setViewStatus(1);
            $mailingList->setUpdatedAt(new DateTimeImmutable());
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_mailing_list_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/import/{mailing}', name: 'subscribers_import', methods: ['GET', 'POST'])]
    public function import(Request $request, EntityManagerInterface $entityManager, $mailing): Response
    {
        $form = $this->createForm(ImportSubscriberType::class);
        $form->handleRequest($request);
        $mailingList = $entityManager->getRepository(MailingList::class)->find($mailing);

        if ($form->isSubmitted() && $form->isValid()) {
            $file = $form->get('file')->getData();
            $status = $this->importSubscribersFromCsv($file, $this->slugger, $mailingList, $entityManager);
            $this->addFlash($status['status'], $status['message']);

            return $this->redirectToRoute('app_mailing_list_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('subscriber/import.html.twig', [
            'form' => $form,
            'mailing_list' => $mailingList,
        ]);
    }

    #[Route('/export/{mailing}', name: 'subscribers_export')]
    public function export(EntityManagerInterface $em, $mailing): Response
    {
        $mailingObj = $em->getRepository(MailingList::class)->find($mailing);
        $subscribers = $em->getRepository(Subscriber::class)->findBy(['list' => $mailingObj, 'viewStatus' => 5]);

        $header = [
            'email', 'firstName', 'lastName', 'language', 'tags', 'mailingList'
        ];

        $rows = [];
        $rows[] = $header;

        foreach ($subscribers as $subscriber) {
            $rows[] = [
                $subscriber->getEmail(),
                $subscriber->getFirstName(),
                $subscriber->getLastName(),
                $subscriber->getLanguage()?->getName(),
                $subscriber->getTags() ? implode(',', $subscriber->getTags()) : '',
                $subscriber->getList()?->getName(),
            ];
        }

        // Build CSV output
        $handle = fopen('php://temp', 'r+');
        foreach ($rows as $row) {
            fputcsv($handle, $row);
        }
        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);

        $filename = "subscribers_export{$mailingObj->getName()}".uniqid().".csv";

        // Return as download
        return new Response(
            $content,
            200,
            [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            ]
        );
    }

    function importSubscribersFromCsv($file, $slugger, MailingList $mailingList, EntityManagerInterface $entityManager): array
    {
        $count = 0;
        $status = ['status' => 'error', 'message' => 'Import failed'];

        if ($file) {
            $originalFilename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $safeFilename = $slugger->slug($originalFilename);
            $newFilename = $safeFilename.'-'.uniqid().'.'.$file->guessExtension();

            try {
                $file->move($this->getParameter('upload_directory'), $newFilename);
            } catch (FileException $e) {
                return $status;
            }

            $path = $this->getParameter('upload_directory') . $newFilename;
            $handle = fopen($path, 'r');

            // Skip header
            fgetcsv($handle);

            while (($data = fgetcsv($handle, 1000, ',')) !== false) {
                [$email, $firstName, $lastName, $language, $tags] = $data;

                if (!$email) {
                    continue;
                }

                $subscriberExist = $entityManager->getRepository(Subscriber::class)->findOneBy([
                    'email' => $email,
                    'list' => $mailingList,
                ]);

                if ($subscriberExist) {
                    continue;
                }

                // get the language else get the first language available
                $langRepo = $entityManager->getRepository(Language::class);
                $languageEntity = $langRepo->findOneBy(['code' => $language]);
                if (!$languageEntity) {
                    $languageEntity = $langRepo->findOneBy([], ['id' => 'ASC']);
                }

                $subscriber = new Subscriber();
                $subscriber->setEmail($email);
                $subscriber->setFirstName($firstName ?: null);
                $subscriber->setLastName($lastName ?: null);
                $subscriber->setTags($tags ? array_map('trim', explode(',', $tags)) : []);
                $subscriber->setList($mailingList);
                $subscriber->setLanguage($languageEntity);
                $subscriber->setUnsubscribeToken($this->unsubscribeTokenService->generateUnsubscribeToken($subscriber->getId()));
                $subscriber->setCreatedAt(new \DateTimeImmutable());
                $subscriber->setUpdatedAt(new \DateTimeImmutable());
                $subscriber->setViewStatus(5);
                $subscriber->setClient($this->user->getClient());

                $entityManager->persist($subscriber);
                $count++;
            }

            fclose($handle);
            $entityManager->flush();
            $status = ['status' => 'success', 'message' => "$count subscribers imported successfully."];
        }

        return $status;
    }
}
