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
        //ADMIN
        $admin = new User();
        $admin->setEmail('admin@example.com');
        $admin->setRoles(['ROLE_USER', 'ROLE_ADMIN']);
        $hashedPassword = $this->passwordHasher->hashPassword($admin, '1234');
        $admin->setPassword($hashedPassword);
        $manager->persist($admin);

        // STUDENT
        $student = new User();
        $student->setEmail('student@example.com');
        $student->setRoles(['ROLE_USER', 'ROLE_STUDENT']);
        $student->setPassword(
            $this->passwordHasher->hashPassword($student, '1234')
        );
        $manager->persist($student);

        //COLLABORATOR PROFESSOR
        $professor = new User();
        $professor->setEmail('professor@example.com');
        $professor->setRoles(['ROLE_USER', 'ROLE_COLLABORATOR_PROFESSOR']);
        $professor->setPassword(
            $this->passwordHasher->hashPassword($professor, '1234')
        );
        $manager->persist($professor);

        // COLLABORATOR ENTITY
        $entityCollaborator = new User();
        $entityCollaborator->setEmail('entity@example.com');
        $entityCollaborator->setRoles(['ROLE_USER', 'ROLE_COLLABORATOR_ENTITY']);
        $entityCollaborator->setPassword(
            $this->passwordHasher->hashPassword($entityCollaborator, '1234')
        );
        $manager->persist($entityCollaborator);

        // BENEFICIARY
        $beneficiary = new User();
        $beneficiary->setEmail('beneficiary@example.com');
        $beneficiary->setRoles(['ROLE_USER', 'ROLE_BENEFICIARY']);
        $beneficiary->setPassword(
            $this->passwordHasher->hashPassword($beneficiary, '1234')
        );
        $manager->persist($beneficiary);

        $manager->flush();
    }
}