<?php

namespace App\DataFixtures;

use App\Entity\Organization;
use App\Entity\User;
use App\Entity\UserType;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class OrganizationFixtures extends Fixture implements DependentFixtureInterface
{
    private UserPasswordHasherInterface $passwordHasher;

    public const ORGANIZATION_REFERENCE = 'organization_';

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        $now = new \DateTimeImmutable();
        $organizationNames = [
            'ONG Corazón y Manos',
            'Fundación ICEAS',
            'Cruz Roja',
            'Centro Penitenciario Madrid VII',
            'Red de Apoyo Legal',
        ];

        foreach ($organizationNames as $index => $name) {
            // Crear el usuario de la organización
            $user = new User();
            $user->setEmail('org' . $index . '@example.com');
            $user->setType($this->getReference(UserTypeFixtures::ORGANIZATION, UserType::class));
            $user->setRoles(['ROLE_ORGANIZATION']);
            $user->setPassword($this->passwordHasher->hashPassword($user, '123456'));
            $user->setActive(true);

            // Crear la organización
            $org = new Organization();
            $org->setName($name);
            $org->setDescription("Descripción de $name");
            $org->setUser($user);
            $org->setActive(true);

            $manager->persist($user);
            $manager->persist($org);

            $this->addReference(self::ORGANIZATION_REFERENCE . $index, $org);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            UserTypeFixtures::class,
        ];
    }
}
