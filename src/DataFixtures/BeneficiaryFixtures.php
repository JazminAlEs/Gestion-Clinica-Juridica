<?php

namespace App\DataFixtures;

use App\Entity\Beneficiary;
use App\Entity\Organization;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class BeneficiaryFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public const BENEFICIARY_REFERENCE = 'beneficiary_';

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create();

        // Obtenemos todas las organizaciones
        $orgRepository = $manager->getRepository(Organization::class);
        $organizations = $orgRepository->findAll();

        // Crear 10 beneficiarios
        for ($i = 0; $i < 10; $i++) {
            // Crear usuario del beneficiario
            $user = new User();
            $user->setEmail('beneficiary' . $i . '@example.com');
            $user->setType('beneficiary');
            $user->setRoles(['ROLE_BENEFICIARY']);
            $user->setPassword($this->passwordHasher->hashPassword($user, '123456'));
            $user->setActive(true);

            // Crear beneficiario
            $beneficiary = new Beneficiary();
            $beneficiary->setUser($user);
            $beneficiary->setFirstName($faker->firstName);
            $beneficiary->setLastName($faker->lastName);
            $beneficiary->setPhone($faker->phoneNumber);
            $beneficiary->setContactEmail($user->getEmail());

            // Aleatoriamente asignar una organización o null
            if ($organizations && rand(0, 1)) {
                $beneficiary->setOrganization($faker->randomElement($organizations));
            }

            $beneficiary->setNotes($faker->paragraph);
            $beneficiary->setActive(true);

            $manager->persist($user);
            $manager->persist($beneficiary);

            $this->addReference(self::BENEFICIARY_REFERENCE . $i, $beneficiary);
        }

        $manager->flush();
    }
}
