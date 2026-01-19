<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        // ADMIN
        $admin = new User();
        $admin->setEmail('admin@example.com');
        $admin->setRoles(['ROLE_ADMIN']); // solo ROLE_ADMIN
        $admin->setType('admin');         // tipo admin
        $admin->setIsActive(true);
        $admin->setPassword($this->passwordHasher->hashPassword($admin, '1234'));
        $manager->persist($admin);

        // STUDENT
        $student = new User();
        $student->setEmail('student@example.com');
        $student->setRoles(['ROLE_USER']);
        $student->setType('student');
        $student->setIsActive(true);
        $student->setPassword($this->passwordHasher->hashPassword($student, '1234'));
        $manager->persist($student);

        // PROFESSOR
        $professor = new User();
        $professor->setEmail('professor@example.com');
        $professor->setRoles(['ROLE_USER']);
        $professor->setType('professor');
        $professor->setIsActive(true);
        $professor->setPassword($this->passwordHasher->hashPassword($professor, '1234'));
        $manager->persist($professor);

        // ORGANIZATION
        $organization = new User();
        $organization->setEmail('organization@example.com');
        $organization->setRoles(['ROLE_USER']);
        $organization->setType('organization');
        $organization->setIsActive(true);
        $organization->setPassword($this->passwordHasher->hashPassword($organization, '1234'));
        $manager->persist($organization);

        // BENEFICIARY
        $beneficiary = new User();
        $beneficiary->setEmail('beneficiary@example.com');
        $beneficiary->setRoles(['ROLE_USER']);
        $beneficiary->setType('beneficiary');
        $beneficiary->setIsActive(true);
        $beneficiary->setPassword($this->passwordHasher->hashPassword($beneficiary, '1234'));
        $manager->persist($beneficiary);

        $manager->flush();
    }
}