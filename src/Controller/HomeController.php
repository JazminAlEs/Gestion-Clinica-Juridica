<?php

namespace App\Controller;

use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomeController extends AbstractController
{
    #[Route('/home/admin', name: 'app_home_admin')]
    #[IsGranted('ROLE_ADMIN')]
    public function admin(): Response
    {
        return $this->render('home/admin.html.twig');
    }

    #[Route('/home/student', name: 'app_home_student')]
    #[IsGranted('ROLE_STUDENT')]
    public function student(): Response
    {
        return $this->render('home/student.html.twig');
    }

    #[Route('/home/professor', name: 'app_home_professor')]
    #[IsGranted('ROLE_COLLABORATOR_PROFESSOR')]
    public function professor(): Response
    {
        return $this->render('home/professor.html.twig');
    }

    #[Route('/home/organization', name: 'app_home_organization')]
    #[IsGranted('ROLE_COLLABORATOR_ORGANIZATION')]
    public function organization(): Response
    {
        return $this->render('home/organization.html.twig');
    }

    #[Route('/home/beneficiary', name: 'app_home_beneficiary')]
    #[IsGranted('ROLE_BENEFICIARY')]
    public function beneficiary(): Response
    {
        return $this->render('home/beneficiary.html.twig');
    }
}
