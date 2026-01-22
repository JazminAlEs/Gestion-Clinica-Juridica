<?php

namespace App\DataFixtures;

use App\Entity\Department;
use App\Entity\Professor;
use App\Entity\User;
use App\Entity\UserType;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class ProfessorFixtures extends Fixture implements DependentFixtureInterface
{
    private UserPasswordHasherInterface $passwordHasher;

    public const PROFESSOR_REFERENCE = 'professor_';

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        $now = new \DateTimeImmutable();
        $departments = [];
        for ($i = 0; $i < 5; $i++) {
            $departments[] = $this->getReference('department_' . $i, Department::class);
        }

        for ($i = 0; $i < 10; $i++) {
            // Crear usuario
            $user = new User();
            $user->setEmail('prof' . $i . '@example.com');
            $user->setType($this->getReference(UserTypeFixtures::PROFESSOR, UserType::class));
            $user->setRoles(['ROLE_PROFESSOR']);
            $user->setPassword($this->passwordHasher->hashPassword($user, '123456'));
            $user->setActive(true);

            // Crear profesor
            $professor = new Professor();
            $professor->setUser($user);
            $professor->setFirstName('ProfesorNombre' . $i);
            $professor->setLastName('ProfesorApellido' . $i);
            $professor->setActive(true);

            // Asignar de 1 a 3 departamentos aleatoriamente
            shuffle($departments);
            $numDepartments = rand(1, 3);
            for ($j = 0; $j < $numDepartments; $j++) {
                $professor->addDepartment($departments[$j]);
            }

            $manager->persist($user);
            $manager->persist($professor);

            $this->addReference(self::PROFESSOR_REFERENCE . $i, $professor);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            DepartmentFixtures::class,
        ];
    }
}
