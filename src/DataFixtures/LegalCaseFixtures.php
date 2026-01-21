<?php

namespace App\DataFixtures;

use App\Entity\CaseStatus;
use App\Entity\CaseType;
use App\Entity\LegalCase;
use App\Entity\Organization;
use App\Entity\Professor;
use App\Entity\Student;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class LegalCaseFixtures extends Fixture implements DependentFixtureInterface, FixtureGroupInterface
{
    public static function getGroups(): array
    {
        return ['case'];
    }

    public function getDependencies(): array
    {
        return [
            StudentFixtures::class,
            ProfessorFixtures::class,
            CaseTypeFixtures::class,
            CaseStatusFixtures::class,
            OrganizationFixtures::class,
        ];
    }

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create();

        $numProfessors = 10;
        $numStudents = 10;
        $numTypes = 7;
        $numStatuses = 7;
        $numOrganizations = 5;

        for ($i = 0; $i < 30; $i++) {
            $case = new LegalCase();
            $case->setTitle($faker->sentence(5));
            $case->setDescription(substr($faker->paragraph, 0, 255));

            $studentIndex = rand(0, $numStudents - 1);
            $professorIndex = rand(0, $numProfessors - 1);

            $case->setAssignedStudent($this->getReference('student_' . $studentIndex, Student::class));
            $case->setAssignedProfessor($this->getReference('professor_' . $professorIndex, Professor::class));

            $typeIndex = rand(0, $numTypes - 1);
            $statusIndex = rand(0, $numStatuses - 1);

            $case->setType($this->getReference('case_type_' . $typeIndex, CaseType::class));
            $case->setStatus($this->getReference('case_status_' . $statusIndex, CaseStatus::class));

            $orgIndex = rand(0, $numOrganizations - 1);
            $case->setOrganization($this->getReference('organization_' . $orgIndex, Organization::class));

            $manager->persist($case);
        }

        $manager->flush();
    }
}
