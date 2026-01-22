<?php

namespace App\DataFixtures;

use App\Entity\Professor;
use App\Entity\Student;
use App\Entity\User;
use App\Entity\UserType;
use DateTimeImmutable;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class StudentFixtures extends Fixture implements DependentFixtureInterface
{
    private UserPasswordHasherInterface $passwordHasher;

    public const STUDENT_REFERENCE = 'student_';

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function getDependencies(): array
    {
        return [
            ProfessorFixtures::class,
        ];
    }

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create();
        $now = new \DateTimeImmutable();

        for ($i = 0; $i < 15; $i++) {
            $user = new User();
            $user->setEmail($faker->unique()->safeEmail);
            $user->setType($this->getReference(UserTypeFixtures::STUDENT, UserType::class));
            $user->setRoles(['ROLE_STUDENT']);
            $user->setPassword($this->passwordHasher->hashPassword($user, '123456'));
            $user->setActive(true);

            // Crear estudiante
            $student = new Student();
            $student->setUser($user);
            $student->setFirstName($faker->firstName);
            $student->setLastName($faker->lastName);
            $student->setDegree($faker->randomElement(['Derecho', 'Administración y Gestión', 'Economía']));
            $student->setActive(true);

            // Asignar tutor aleatorio de los profesores
            $tutorIndex = rand(0, 9); // suponiendo que hay 10 profesores cargados
            $tutor = $this->getReference('professor_' . $tutorIndex, Professor::class)->getUser();
            $student->setTutor($tutor);

            // Fechas de prácticas aleatorias
            $internshipStart = $faker->dateTimeBetween('-6 months', 'now');
            $internshipEnd = (clone $internshipStart)->modify('+3 months');
            $student->setInternshipStart(DateTimeImmutable::createFromMutable($internshipStart));
            $student->setInternshipEnd(DateTimeImmutable::createFromMutable($internshipEnd));

            $manager->persist($user);
            $manager->persist($student);

            $this->addReference(self::STUDENT_REFERENCE . $i, $student);
        }

        $manager->flush();
    }
}
