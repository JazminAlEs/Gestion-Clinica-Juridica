<?php

namespace App\Controller;

use App\Form\Type\ChangeLanguageType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ChangeLanguageController extends AbstractController
{
    #[Route('/change-language', name: 'change_language')]
    public function changeLanguage(Request $request): Response
    {
        $form = $this->createForm(ChangeLanguageType::class, ['locale' => $request->getSession()->get('_locale', 'es')]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // obtener el locale enviado por el formulario
            $data = $form->getData();
            $locale = $data['locale'] ?? 'es';

            // guardar en sesión
            $request->getSession()->set('_locale', $locale);
            // forzar persistencia inmediata de la sesión (útil en dev)
            $request->getSession()->save();

            // preparar redirect y cookie fallback
            $referer = $request->headers->get('referer');
            $response = $this->redirect($referer ?? $this->generateUrl('home'));

            $cookie = new Cookie(
                '_locale',
                $locale,
                (new \DateTime('+1 year'))->getTimestamp(),
                '/',
                null,
                $request->isSecure(),
                false,
                false,
                Cookie::SAMESITE_LAX
            );
            $response->headers->setCookie($cookie);

            return $response;
        }

        return $this->render('home/change_language.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}