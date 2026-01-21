<?php

namespace App\DataFixtures;

use App\Entity\ProjectStatus;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Persistence\ObjectManager;

class ProjectStatusFixtures extends Fixture implements FixtureGroupInterface
{
    public static function getGroups(): array
    {
        return ['project'];
    }

    public const PROJECT_STATUS_REFERENCE = 'project_status_';

    public function load(ObjectManager $manager): void
    {
        $statuses = [
            'Sin empezar' => 'sin_empezar',
            'Pospuesto' => 'pospuesto',
            'En progreso' => 'en_progreso',
            'Cerrado / Archivado' => 'cerrado_archivado',
        ];

        $index = 0;

        foreach ($statuses as $name => $slug) {
            $status = new ProjectStatus();
            $status->setName($name);
            $status->setSlug($slug);
            $status->setActive(true);

            $manager->persist($status);

            $this->addReference(
                self::PROJECT_STATUS_REFERENCE . $index, $status);

            $index++;
        }

        $manager->flush();
    }
}
