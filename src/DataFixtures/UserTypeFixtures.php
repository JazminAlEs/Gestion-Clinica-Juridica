<?php

namespace App\DataFixtures;

use App\Entity\UserType;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class UserTypeFixtures extends Fixture
{

    public const ADMIN = 'admin';
    public const STUDENT = 'student';
    public const PROFESSOR = 'professor';
    public const ORGANIZATION = 'organization';
    public const BENEFICIARY = 'beneficiary';

    public function load(ObjectManager $manager): void
    {
        $types = [
            self::ADMIN => 'Admin',
            self::STUDENT => 'Student',
            self::PROFESSOR => 'Professor',
            self::ORGANIZATION => 'Organization',
            self::BENEFICIARY => 'Beneficiary',
        ];

        foreach ($types as $ref => $name) {
            $userType = new UserType();
            $userType->setName($name);
            $manager->persist($userType);
            $this->addReference($ref, $userType);
        }

        $manager->flush();
    }
}
