<?php

namespace App\Entity;

use App\Entity\Traits\ActivableTrait;
use App\Entity\Traits\ContactableTrait;
use App\Entity\Traits\FileableTrait;
use App\Entity\Traits\NameableTrait;
use App\Entity\Traits\NotesTrait;
use App\Entity\Traits\TimestampableTrait;
use App\Repository\ProfessorRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: ProfessorRepository::class)]
#[ORM\HasLifecycleCallbacks]
#[UniqueEntity(
    fields: ['user'],
    message: 'professor.unique_user'
)]
class Professor
{
    use NameableTrait;
    use ContactableTrait;
    use NotesTrait;
    use FileableTrait;
    use ActivableTrait;
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToOne(inversedBy: 'professor', cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinColumn(nullable: false, onDelete: "CASCADE")]
    private ?User $user = null;

    #[ORM\ManyToMany(targetEntity: Department::class)]
    #[ORM\JoinTable(name: 'professor_department')]
    private Collection $departments;

    public function __construct()
    {
        $this->departments = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getDepartments(): Collection
    {
        return $this->departments;
    }

    public function addDepartment(Department $department): static
    {
        if (!$this->departments->contains($department)) {
            $this->departments->add($department);
        }

        return $this;
    }

    public function removeDepartment(Department $department): static
    {
        $this->departments->removeElement($department);
        return $this;
    }

    public function getFullName(): string
    {
        $first = $this->firstName ?? '';
        $last = $this->lastName ?? '';
        $fullName = trim("$first $last");
        return $fullName !== '' ? $fullName : 'Professor';
    }

    public function __toString(): string
    {
        return $this->getFullName();
    }

    public function getDepartmentsNames(): string
    {
        return implode(', ', $this->departments->map(fn($d) => (string)$d)->toArray());
    }

}
