<?php

namespace App\DataFixtures;

use App\Entity\Department;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class DepartmentFixtures extends Fixture
{
    public const DEPARTMENT_REFERENCE = 'department_';

    public function load(ObjectManager $manager): void
    {
        $now = new \DateTimeImmutable();
        // Lista de departamentos de derecho
        $departments = [
            'Civil',
            'Mercantil',
            'Administrativo',
            'Laboral',
            'Penal',
            'Penitenciario',
        ];

        foreach ($departments as $index => $name) {
            $department = new Department();
            $department->setName($name);
            $department->setDescription("Departamento de Derecho $name");
            $department->setActive(true);

            $manager->persist($department);

            $this->addReference(self::DEPARTMENT_REFERENCE . $index, $department);
        }

        $manager->flush();
    }
}
