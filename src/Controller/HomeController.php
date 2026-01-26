<?php

namespace App\Controller;

use App\Entity\Beneficiary;
use App\Entity\CaseEvent;
use App\Entity\CaseStatus;
use App\Entity\CaseType;
use App\Entity\Department;
use App\Entity\File;
use App\Entity\GeneratedReport;
use App\Entity\LegalCase;
use App\Entity\Organization;
use App\Entity\Professor;
use App\Entity\Project;
use App\Entity\ProjectStatus;
use App\Entity\ProjectType;
use App\Entity\Student;
use App\Entity\User;
use App\Entity\UserType;
use App\Repository\CaseEventRepository;
use App\Repository\LegalCaseRepository;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Assets;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;

#[AdminDashboard(routePath: '/home', routeName: 'home')]
class HomeController extends AbstractDashboardController
{
    private LegalCaseRepository $legalCaseRepository;
    private CaseEventRepository $caseEventRepository;

    public function __construct(LegalCaseRepository $legalCaseRepository, CaseEventRepository $caseEventRepository)
    {
        $this->legalCaseRepository = $legalCaseRepository;
        $this->caseEventRepository = $caseEventRepository;
    }

    public function index(): Response
    {
        //return parent::index();
        $now = new \DateTimeImmutable();

        $openCases = $this->legalCaseRepository->countCasesByCategory('abiertos');
        $pendingCases = $this->legalCaseRepository->countCasesByCategory('pendientes');
        $closedCasesThisMonth = $this->legalCaseRepository->countCasesByCategory('cerrados', $now);
        $totalCases = $this->legalCaseRepository->countTotalCases();

        return $this->render('home/dashboard.html.twig', [
            'openCases' => $openCases,
            'pendingCases' => $pendingCases,
            'closedCasesThisMonth' => $closedCasesThisMonth,
            'totalCases' => $totalCases,
            'upcomingEvents' => $this->caseEventRepository->findUpcomingEvents(5),
        ]);
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('<img src="../images/logo.png" style="max-height:50px;" alt="CJ Logo">')
            ->setFaviconPath('images/logo.png')
            ->setTranslationDomain('messages')
            ->renderContentMaximized();
    }

    public function configureAssets(): Assets
    {
        return Assets::new()
            ->addCssFile('css/admin.css');
    }

    public function configureMenuItems(): iterable
    {
        // Dashboard
        yield MenuItem::linkToDashboard('menu.dashboard', 'fa fa-home');

        if (!$this->isGranted('ROLE_BENEFICIARY') && !$this->isGranted('ROLE_ORGANIZATION')) {
            yield MenuItem::linkToCrud('menu.events', 'fas fa-briefcase', CaseEvent::class);
        }

        // Legal cases
        yield MenuItem::section('menu.legal_cases');
        yield MenuItem::linkToCrud('menu.legal_cases', 'fas fa-briefcase', LegalCase::class);
        if ($this->isGranted('ROLE_ADMIN')) {
            yield MenuItem::linkToCrud('menu.case_types', 'fas fa-list', CaseType::class);
            yield MenuItem::linkToCrud('menu.case_statuses', 'fas fa-flag', CaseStatus::class);
        }

        //Generated Reports
        if ($this->isGranted('ROLE_ADMIN')) {
            yield MenuItem::linkToCrud('menu.reports', 'fas fa-file-pdf', GeneratedReport::class);
        } // Estudiantes y profesores también lo ven
        elseif ($this->isGranted('ROLE_STUDENT') || $this->isGranted('ROLE_PROFESSOR')) {
            yield MenuItem::linkToCrud('menu.reports', 'fas fa-file-pdf', GeneratedReport::class);
        }


        // Projects
        if ($this->isGranted('ROLE_ADMIN')) {
            // Admins ven todo sin filtros
            yield MenuItem::section('menu.projects');
            yield MenuItem::linkToCrud('menu.projects', 'fas fa-project-diagram', Project::class);
            yield MenuItem::linkToCrud('menu.project_types', 'fas fa-list-alt', ProjectType::class);
            yield MenuItem::linkToCrud('menu.project_statuses', 'fas fa-flag-checkered', ProjectStatus::class);
        } elseif ($this->isGranted('ROLE_STUDENT')) {
            // Estudiantes ven dos opciones separadas
            yield MenuItem::section('menu.projects');
            yield MenuItem::linkToCrud('Proyectos que coordino', 'fas fa-user-tie', Project::class)
                ->setQueryParameter('filter', 'coordinator');
            yield MenuItem::linkToCrud('Proyectos donde participo', 'fas fa-users', Project::class)
                ->setQueryParameter('filter', 'participant');
        } elseif ($this->isGranted('ROLE_PROFESSOR') || $this->isGranted('ROLE_ORGANIZATION')) {
            // Profesores y organizaciones ven todos sus proyectos
            yield MenuItem::section('menu.projects');
            yield MenuItem::linkToCrud('menu.projects', 'fas fa-project-diagram', Project::class);
        }


        // Collaborators
        if ($this->isGranted('ROLE_ADMIN')) {
            yield MenuItem::section('menu.collaborators');
            yield MenuItem::linkToCrud('menu.beneficiaries', 'fas fa-user-friends', Beneficiary::class);
            yield MenuItem::linkToCrud('menu.organizations', 'fas fa-building', Organization::class);
        }

        // Others
        if ($this->isGranted('ROLE_ADMIN')) {
            yield MenuItem::section('menu.others');
            yield MenuItem::linkToCrud('menu.departments', 'fas fa-sitemap', Department::class);
            yield MenuItem::linkToCrud('menu.files', 'fas fa-file', File::class);
        }

        // Users
        yield MenuItem::section('menu.users')->setPermission('ROLE_ADMIN');
        yield MenuItem::linkToCrud('menu.users', 'fas fa-user', User::class)->setPermission('ROLE_ADMIN');
        yield MenuItem::linkToCrud('menu.students', 'fas fa-graduation-cap', Student::class)->setPermission('ROLE_ADMIN');
        yield MenuItem::linkToCrud('menu.professors', 'fas fa-chalkboard-teacher', Professor::class)->setPermission('ROLE_ADMIN');
        yield MenuItem::linkToCrud('menu.user_types', 'fas fa-user-tag', UserType::class)->setPermission('ROLE_ADMIN');

        // Configuration
        yield MenuItem::section('menu.configuration');
        yield MenuItem::linkToRoute(
            'menu.language',
            'fas fa-language',
            'change_language'
        );
    }
}
