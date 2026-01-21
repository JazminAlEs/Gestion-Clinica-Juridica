<?php

namespace App\DataFixtures;

use App\Entity\ProjectType;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Persistence\ObjectManager;

class ProjectTypeFixtures extends Fixture implements FixtureGroupInterface
{
    public static function getGroups(): array
    {
        return ['project'];
    }

    public const PROJECT_TYPE_REFERENCE = 'project_type_';

    public function load(ObjectManager $manager): void
    {
        $types = [
            'Charlas' => 'charlas',
            'Cárceles' => 'carceles',
            'Divulgación / Alfabetización jurídica' => 'divulgacion_alfabetizacion',
            'Manual / Guía' => 'manual_guia',
            'Documentación' => 'documentacion',
        ];

        $index = 0;

        foreach ($types as $name => $slug) {
            $type = new ProjectType();
            $type->setName($name);
            $type->setSlug($slug);
            $type->setActive(true);

            $manager->persist($type);

            $this->addReference(
                self::PROJECT_TYPE_REFERENCE . $index,
                $type
            );

            $index++;
        }

        $manager->flush();
    }
}
