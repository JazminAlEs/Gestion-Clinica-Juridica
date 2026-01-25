<?php

namespace App\EventSubscriber;

use App\Repository\CaseEventRepository;
use CalendarBundle\Entity\Event;
use CalendarBundle\Event\CalendarEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class CalendarSubscriber implements EventSubscriberInterface
{
    private CaseEventRepository $repository;
    private UrlGeneratorInterface $router;

    public function __construct(CaseEventRepository $repository, UrlGeneratorInterface $router)
    {
        $this->repository = $repository;
        $this->router = $router;
    }

    public static function getSubscribedEvents()
    {
        return [
            CalendarEvent::class => 'onCalendarSetData',
        ];
    }

    public function onCalendarSetData(CalendarEvent $calendarEvent): void
    {
        $start = $calendarEvent->getStart();
        $end = $calendarEvent->getEnd();

        $events = $this->repository
            ->createQueryBuilder('e')
            ->where('e.startAt BETWEEN :start AND :end OR e.endAt BETWEEN :start AND :end')
            ->setParameter('start', $start->format('Y-m-d H:i:s'))
            ->setParameter('end', $end->format('Y-m-d H:i:s'))
            ->getQuery()
            ->getResult();

        foreach ($events as $e) {
            $event = new Event(
                $e->getTitle(),
                $e->getStartAt(),
                $e->getEndAt()
            );

            $event->addOption('url', $this->router->generate('app_caseevent_show', [
                'id' => $e->getId(),
            ]));

            $calendarEvent->addEvent($event);
        }
    }
}