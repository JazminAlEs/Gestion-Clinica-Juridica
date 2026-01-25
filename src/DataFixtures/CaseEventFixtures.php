<?php

namespace App\DataFixtures;

use App\Entity\CaseEvent;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class CaseEventFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $event1 = new CaseEvent();
        $event1->setTitle('Audiencia de Caso A');
        $event1->setStartAt(new \DateTimeImmutable('+1 day 10:00'));
        $event1->setEndAt(new \DateTimeImmutable('+1 day 11:00'));
        $manager->persist($event1);

        $event2 = new CaseEvent();
        $event2->setTitle('Reunión de Formación');
        $event2->setStartAt(new \DateTimeImmutable('+2 days 14:00'));
        $event2->setEndAt(new \DateTimeImmutable('+2 days 16:00'));
        $manager->persist($event2);

        $event3 = new CaseEvent();
        $event3->setTitle('Audiencia de Caso B');
        $event3->setStartAt(new \DateTimeImmutable('+3 days 09:30'));
        $event3->setEndAt(new \DateTimeImmutable('+3 days 10:30'));
        $manager->persist($event3);

        $manager->flush();
    }
}
