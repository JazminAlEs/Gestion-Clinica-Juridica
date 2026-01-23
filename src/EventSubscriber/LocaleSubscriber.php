<?php

namespace App\EventSubscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;

class LocaleSubscriber implements EventSubscriberInterface
{
    private string $defaultLocale;

    public function __construct(string $defaultLocale = 'es')
    {
        $this->defaultLocale = $defaultLocale;
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        $request = $event->getRequest();
        // 1) prefer cookie _locale si existe (útil si la sesión falla)
        $locale = $request->cookies->get('_locale');
        // 2) si no hay cookie, intentar leer la sesión (arrancándola si existe)
        if (!$locale) {
            $session = $request->getSession();
            if ($session) {
                if (!$session->isStarted()) {
                    $session->start();
                }
                $locale = $session->get('_locale', null);
            }
        }
        // 3) fallback al default
        $locale = $locale ?? $this->defaultLocale;
        $request->setLocale($locale);
    }

    public static function getSubscribedEvents(): array
    {
        return [KernelEvents::REQUEST => [['onKernelRequest', 20]]];
    }
}