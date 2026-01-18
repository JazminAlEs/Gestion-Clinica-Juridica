<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class SecurityController extends AbstractController
{
    #[Route(path: '/login', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        if ($this->getUser()) {
            $user = $this->getUser();

            $roleRoutes = [
                'ROLE_ADMIN' => 'app_home_admin',
                'ROLE_STUDENT' => 'app_home_student',
                'ROLE_COLLABORATOR_PROFESSOR' => 'app_home_professor',
                'ROLE_COLLABORATOR_ORGANIZATION' => 'app_home_organization',
                'ROLE_BENEFICIARY' => 'app_home_beneficiary',
            ];

            foreach ($roleRoutes as $role => $route) {
                if (in_array($role, $user->getRoles())) {
                    return $this->redirectToRoute($route);
                }
            }

            // si no tiene rol conocido → redirigir al login
            return $this->redirectToRoute('app_logout');
        }

        // get the login error if there is one
        $error = $authenticationUtils->getLastAuthenticationError();
        // last username entered by the user
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/login.html.twig', ['last_username' => $lastUsername, 'error' => $error]);
    }

    #[Route(path: '/logout', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('This method can be blank - it will be intercepted by the logout key on your firewall.');
    }
}
