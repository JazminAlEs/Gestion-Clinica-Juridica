<?php

namespace App\Entity;

use AllowDynamicProperties;
use App\Entity\Traits\FileableTrait;
use App\Entity\Traits\TimestampableTrait;
use App\Repository\ProjectRepository;
use DateTimeInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[AllowDynamicProperties]
#[ORM\HasLifecycleCallbacks]
#[ORM\Entity(repositoryClass: ProjectRepository::class)]
class Project
{
    use FileableTrait;
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $title = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?DateTimeInterface $startDate = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?DateTimeInterface $endDate = null;

    #[ORM\ManyToOne]
    private ?ProjectStatus $projectStatus = null;

    #[ORM\ManyToMany(targetEntity: ProjectType::class)]
    private Collection $projectType;

    #[ORM\ManyToMany(targetEntity: Student::class)]
    private Collection $students;

    #[ORM\ManyToOne]
    private ?Student $coordinator = null;

    #[ORM\ManyToMany(targetEntity: Professor::class)]
    private Collection $professors;

    #[ORM\ManyToMany(targetEntity: Organization::class)]
    private Collection $organization;

    public function __construct()
    {
        $this->projectType = new ArrayCollection();
        $this->students = new ArrayCollection();
        $this->professors = new ArrayCollection();
        $this->organization = new ArrayCollection();

        $this->getFiles();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getStartDate(): ?DateTimeInterface
    {
        return $this->startDate;
    }

    public function setStartDate(?DateTimeInterface $startDate): static
    {
        $this->startDate = $startDate;

        return $this;
    }

    public function getEndDate(): ?DateTimeInterface
    {
        return $this->endDate;
    }

    public function setEndDate(?DateTimeInterface $endDate): static
    {
        $this->endDate = $endDate;

        return $this;
    }

    public function getProjectStatus(): ?ProjectStatus
    {
        return $this->projectStatus;
    }

    public function setProjectStatus(?ProjectStatus $ProjectStatus): static
    {
        $this->projectStatus = $ProjectStatus;

        return $this;
    }

    /**
     * @return Collection<int, ProjectType>
     */
    public function getProjectType(): Collection
    {
        return $this->projectType;
    }

    public function addProjectType(ProjectType $projectType): static
    {
        if (!$this->projectType->contains($projectType)) {
            $this->projectType->add($projectType);
        }

        return $this;
    }

    public function removeProjectType(ProjectType $projectType): static
    {
        $this->projectType->removeElement($projectType);

        return $this;
    }

    /**
     * @return Collection<int, Student>
     */
    public function getStudents(): Collection
    {
        return $this->students;
    }

    public function addStudent(Student $student): static
    {
        if (!$this->students->contains($student)) {
            $this->students->add($student);
        }

        return $this;
    }

    public function removeStudent(Student $student): static
    {
        $this->students->removeElement($student);

        return $this;
    }

    public function getCoordinator(): ?Student
    {
        return $this->coordinator;
    }

    public function setCoordinator(?Student $coordinator): static
    {
        $this->coordinator = $coordinator;

        return $this;
    }

    /**
     * @return Collection<int, Professor>
     */
    public function getProfessors(): Collection
    {
        return $this->professors;
    }

    public function addProfessor(Professor $professor): static
    {
        if (!$this->professors->contains($professor)) {
            $this->professors->add($professor);
        }

        return $this;
    }

    public function removeProfessor(Professor $professor): static
    {
        $this->professors->removeElement($professor);

        return $this;
    }

    /**
     * @return Collection<int, Organization>
     */
    public function getOrganization(): Collection
    {
        return $this->organization;
    }

    public function addOrganization(Organization $organization): static
    {
        if (!$this->organization->contains($organization)) {
            $this->organization->add($organization);
        }

        return $this;
    }

    public function removeOrganization(Organization $organization): static
    {
        $this->organization->removeElement($organization);

        return $this;
    }
}
