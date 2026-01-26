<?php

namespace App\Entity;

use App\Entity\Traits\ActivableTrait;
use App\Entity\Traits\ContactableTrait;
use App\Entity\Traits\FileableTrait;
use App\Entity\Traits\NameableTrait;
use App\Entity\Traits\NotesTrait;
use App\Entity\Traits\TimestampableTrait;
use App\Repository\StudentRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: StudentRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Student
{
    use NameableTrait;
    use ActivableTrait;
    use ContactableTrait;
    use NotesTrait;
    use TimestampableTrait;
    use FileableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToOne(inversedBy: 'student', cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinColumn(nullable: false, onDelete: "CASCADE")]
    private ?User $user = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $degree = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true)]
    private ?Professor $tutor = null;

    #[ORM\Column(type: 'date_immutable', nullable: true)]
    private ?\DateTimeImmutable $internshipStart = null;

    #[ORM\Column(type: 'date_immutable', nullable: true)]
    private ?\DateTimeImmutable $internshipEnd = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getDegree(): ?string
    {
        return $this->degree;
    }

    public function setDegree(?string $degree): static
    {
        $this->degree = $degree;

        return $this;
    }

    public function getInternshipStart(): ?\DateTimeImmutable
    {
        return $this->internshipStart;
    }

    public function setInternshipStart(?\DateTimeImmutable $internshipStart): static
    {
        $this->internshipStart = $internshipStart;

        return $this;
    }

    public function getInternshipEnd(): ?\DateTimeImmutable
    {
        return $this->internshipEnd;
    }

    public function setInternshipEnd(?\DateTimeImmutable $internshipEnd): static
    {
        $this->internshipEnd = $internshipEnd;

        return $this;
    }

    public function getTutor(): ?Professor
    {
        return $this->tutor;
    }

    public function setTutor(?Professor $tutor): void
    {
        $this->tutor = $tutor;
    }

    public function getFullName(): string
    {
        $first = $this->firstName ?? '';
        $last = $this->lastName ?? '';
        $fullName = trim("$first $last");
        return $fullName !== '' ? $fullName : 'student.default_name';
    }

    public function __toString(): string
    {
        return $this->getFullName();
    }
}
