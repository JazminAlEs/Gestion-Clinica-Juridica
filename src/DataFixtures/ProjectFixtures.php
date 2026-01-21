<?php

namespace App\DataFixtures;

use App\Entity\Organization;
use App\Entity\Professor;
use App\Entity\Project;
use App\Entity\ProjectStatus;
use App\Entity\ProjectType;
use App\Entity\Student;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class ProjectFixtures extends Fixture implements DependentFixtureInterface, FixtureGroupInterface
{
    public static function getGroups(): array
    {
        return ['project'];
    }

    public function getDependencies(): array
    {
        return [
            ProjectStatusFixtures::class,
            ProjectTypeFixtures::class,
            StudentFixtures::class,
            ProfessorFixtures::class,
            OrganizationFixtures::class,
        ];
    }

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create();

        $numStudents = 10;
        $numProfessors = 5;
        $numStatuses = 4;
        $numTypes = 5;
        $numOrganizations = 5;

        for ($i = 0; $i < 20; $i++) {
            $project = new Project();
            $project->setTitle($faker->sentence(4));
            $project->setDescription($faker->paragraph);

            // Fechas aleatorias
            $project->setStartDate($faker->dateTimeBetween('-2 years', 'now'));
            $project->setEndDate($faker->dateTimeBetween('now', '+1 year'));

            // Estado
            $statusIndex = rand(0, $numStatuses - 1);
            $project->setProjectStatus($this->getReference('project_status_' . $statusIndex, ProjectStatus::class));

            // Tipos aleatorios (1 a 2 tipos por proyecto)
            $typeIndexes = $faker->randomElements(range(0, $numTypes - 1), rand(1, 2));
            foreach ($typeIndexes as $typeIndex) {
                $project->addProjectType($this->getReference('project_type_' . $typeIndex, ProjectType::class));
            }

            // Estudiantes aleatorios (1 a 3 por proyecto)
            $studentIndexes = $faker->randomElements(range(0, $numStudents - 1), rand(1, 3));
            foreach ($studentIndexes as $studentIndex) {
                $project->addStudent($this->getReference('student_' . $studentIndex, Student::class));
            }

            // Coordinador aleatorio (uno de los estudiantes)
            $coordinatorIndex = $studentIndexes[array_rand($studentIndexes)];
            $project->setCoordinator($this->getReference('student_' . $coordinatorIndex, Student::class));

            // Profesores aleatorios (1 a 2)
            $professorIndexes = $faker->randomElements(range(0, $numProfessors - 1), rand(1, 2));
            foreach ($professorIndexes as $profIndex) {
                $project->addProfessor($this->getReference('professor_' . $profIndex, Professor::class));
            }

            // Organizaciones aleatorias (1 a 3)
            $orgIndexes = $faker->randomElements(range(0, $numOrganizations - 1), rand(1, 3));
            foreach ($orgIndexes as $orgIndex) {
                $project->addOrganization($this->getReference('organization_' . $orgIndex, Organization::class));
            }

            $manager->persist($project);
        }

        $manager->flush();
    }
}
