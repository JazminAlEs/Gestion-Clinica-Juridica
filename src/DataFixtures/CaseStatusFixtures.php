<?php

namespace App\DataFixtures;

use App\Entity\CaseStatus;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Persistence\ObjectManager;

class CaseStatusFixtures extends Fixture implements FixtureGroupInterface
{
    public static function getGroups(): array
    {
        return ['case'];
    }

    public const CASE_STATUS_REFERENCE = 'case_status_';

    public function load(ObjectManager $manager): void
    {
        $statuses = [
            'Sin empezar',
            'En progreso',
            'Pendiente documentación',
            'Pendiente respuesta',
            'Expediente en progreso',
            'Cerrado',
            'Archivado',
        ];

        foreach ($statuses as $index => $name) {
            $status = new CaseStatus();
            $status->setName($name);
            $status->setSlug(strtolower(str_replace(' ', '-', $name)));
            $status->setActive(true);

            $manager->persist($status);

            $this->addReference(self::CASE_STATUS_REFERENCE . $index, $status);
        }

        $manager->flush();
    }
}
