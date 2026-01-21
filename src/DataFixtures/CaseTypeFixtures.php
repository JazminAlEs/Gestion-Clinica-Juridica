<?php

namespace App\DataFixtures;

use App\Entity\CaseType;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Persistence\ObjectManager;

class CaseTypeFixtures extends Fixture implements FixtureGroupInterface
{
    public static function getGroups(): array
    {
        return ['case'];
    }

    public const CASE_TYPE_REFERENCE = 'case_type_';

    public function load(ObjectManager $manager): void
    {
        $types = [
            'Extranjería',
            'Discapacidad',
            'Prestaciones Sociales',
            'Penitenciario',
            'Familia',
            'Embargos',
            'Administrativo',
        ];

        foreach ($types as $index => $name) {
            $caseType = new CaseType();
            $caseType->setName($name);
            $caseType->setSlug(strtolower(str_replace(' ', '-', $name)));
            $caseType->setActive(true);

            $manager->persist($caseType);

            $this->addReference(self::CASE_TYPE_REFERENCE . $index, $caseType);
        }

        $manager->flush();
    }
}
