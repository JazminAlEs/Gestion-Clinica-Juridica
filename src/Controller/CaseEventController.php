<?php

namespace App\Controller;

use App\Controller\Admin\CaseEventCrudController;
use App\Entity\CaseEvent;
use App\Form\CaseEventType;
use App\Repository\CaseEventRepository;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/case/event')]
class CaseEventController extends AbstractController
{
    private AdminUrlGenerator $adminUrlGenerator;

    public function __construct(AdminUrlGenerator $adminUrlGenerator)
    {
        $this->adminUrlGenerator = $adminUrlGenerator;
    }

    #[Route('/events', name: 'app_caseevent_events', methods: ['GET'])]
    public function events(CaseEventRepository $repo): JsonResponse
    {
        $events = $repo->findAll();
        $data = [];

        foreach ($events as $e) {
            $data[] = [
                'title' => $e->getTitle(),
                'start' => $e->getStartAt()->format('Y-m-d H:i:s'),
                'end' => $e->getEndAt()?->format('Y-m-d H:i:s'),
                'url' => $this->adminUrlGenerator
                    ->setController(CaseEventCrudController::class)
                    ->setAction('detail')
                    ->setEntityId($e->getId())
                    ->generateUrl(),
            ];
        }

        return $this->json($data);
    }

    #[Route('/', name: 'app_case_event_index', methods: ['GET'])]
    public function index(CaseEventRepository $caseEventRepository): Response
    {
        return $this->render('case_event/index.html.twig', [
            'case_events' => $caseEventRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_case_event_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $caseEvent = new CaseEvent();
        $form = $this->createForm(CaseEventType::class, $caseEvent);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($caseEvent);
            $entityManager->flush();

            return $this->redirectToRoute('app_case_event_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('case_event/new.html.twig', [
            'case_event' => $caseEvent,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_case_event_show', methods: ['GET'])]
    public function show(CaseEvent $caseEvent): Response
    {
        return $this->render('case_event/show.html.twig', [
            'case_event' => $caseEvent,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_case_event_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, CaseEvent $caseEvent, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(CaseEventType::class, $caseEvent);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_case_event_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('case_event/edit.html.twig', [
            'case_event' => $caseEvent,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_case_event_delete', methods: ['POST'])]
    public function delete(Request $request, CaseEvent $caseEvent, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $caseEvent->getId(), $request->request->get('_token'))) {
            $entityManager->remove($caseEvent);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_case_event_index', [], Response::HTTP_SEE_OTHER);
    }
}
