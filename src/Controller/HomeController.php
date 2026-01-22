<?php

namespace App\Controller;

use App\Entity\Beneficiary;
use App\Entity\CaseStatus;
use App\Entity\CaseType;
use App\Entity\Department;
use App\Entity\File;
use App\Entity\LegalCase;
use App\Entity\Organization;
use App\Entity\Professor;
use App\Entity\Project;
use App\Entity\ProjectStatus;
use App\Entity\ProjectType;
use App\Entity\Student;
use App\Entity\User;
use App\Entity\UserType;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;

#[AdminDashboard(routePath: '/home', routeName: 'home')]
class HomeController extends AbstractDashboardController
{
    public function index(): Response
    {
        //return parent::index();

        return $this->render('home/dashboard.html.twig');

        // Option 3. You can render some custom template to display a proper dashboard with widgets, etc.
        // (tip: it's easier if your template extends from @EasyAdmin/page/content.html.twig)
        //
        // return $this->render('some/path/my-dashboard.html.twig');
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('CJ');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Dashboard', 'fa fa-home');

        yield MenuItem::section('Casos');
        yield MenuItem::linkToCrud('Casos', 'fas fa-briefcase', LegalCase::class);
        yield MenuItem::linkToCrud('Tipos de Caso', 'fas fa-list', CaseType::class);
        yield MenuItem::linkToCrud('Estados de Caso', 'fas fa-flag', CaseStatus::class);

        yield MenuItem::section('Proyectos');
        yield MenuItem::linkToCrud('Proyectos', 'fa fa-flag', Project::class);
        yield MenuItem::linkToCrud('Tipos de Proyecto', 'fa fa-flag', ProjectType::class);
        yield MenuItem::linkToCrud('Estados de Proyecto', 'fa fa-flag', ProjectStatus::class);


        yield MenuItem::section('Organizaciones y Beneficiarios');
        yield MenuItem::linkToCrud('Beneficiarios', 'fa fa-user-friends', Beneficiary::class);
        yield MenuItem::linkToCrud('Organizaciones', 'fa fa-building', Organization::class);

        yield MenuItem::section('Otros');
        yield MenuItem::linkToCrud('Departamentos', 'fa fa-sitemap', Department::class);
        yield MenuItem::linkToCrud('Expedientes', 'fa fa-file', File::class);

        yield MenuItem::section('Usuarios');
        yield MenuItem::linkToCrud('Usuarios', 'fa fa-user', User::class)->setPermission('ROLE_ADMIN');
        yield MenuItem::linkToCrud('Estudiantes', 'fa fa-graduation-cap', Student::class);
        yield MenuItem::linkToCrud('Profesores', 'fa fa-chalkboard-teacher', Professor::class);
        yield MenuItem::linkToCrud('Tipos de Usuarios', 'fa fa-graduation-cap', UserType::class);
    }
}
