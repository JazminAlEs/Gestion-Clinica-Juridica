<?php

namespace App\Entity;

use App\Entity\Traits\FileableTrait;
use App\Entity\Traits\TimestampableTrait;
use App\Repository\LegalCaseRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: LegalCaseRepository::class)]
#[ORM\HasLifecycleCallbacks]
class LegalCase
{
    use FileableTrait;
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $title = null;

    #[ORM\Column(type: 'text', nullable: true)]
    #[Assert\Length(
        max: 1000,
        maxMessage: 'La descripción no puede superar los {{ limit }} caracteres.')]
    private ?string $description = null;

    #[ORM\Column(type: 'json', nullable: true)]
    private ?array $aiSuggestion = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true)]
    private ?Student $assignedStudent = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true)]
    private ?Professor $assignedProfessor = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true)]
    private ?Beneficiary $beneficiary = null;

    #[ORM\ManyToOne]
    private ?CaseType $type = null;

    #[ORM\ManyToOne]
    private ?CaseStatus $status = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true)]
    private ?Organization $organization = null;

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

    public function getDescriptionPlain(): ?string
    {
        return strip_tags($this->description);
    }

    public function getAiSuggestion(): ?array
    {
        return $this->aiSuggestion;
    }

    public function setAiSuggestion(?array $aiSuggestion): self
    {
        $this->aiSuggestion = $aiSuggestion;
        return $this;
    }

    public function getAssignedStudent(): ?Student
    {
        return $this->assignedStudent;
    }

    public function setAssignedStudent(?Student $assignedStudent): static
    {
        $this->assignedStudent = $assignedStudent;

        return $this;
    }

    public function getAssignedProfessor(): ?Professor
    {
        return $this->assignedProfessor;
    }

    public function setAssignedProfessor(?Professor $assignedProfessor): static
    {
        $this->assignedProfessor = $assignedProfessor;

        return $this;
    }

    public function getType(): ?CaseType
    {
        return $this->type;
    }

    public function setType(?CaseType $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getStatus(): ?CaseStatus
    {
        return $this->status;
    }

    public function setStatus(?CaseStatus $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getOrganization(): ?Organization
    {
        return $this->organization;
    }

    public function setOrganization(?Organization $organization): static
    {
        $this->organization = $organization;

        return $this;
    }

    public function getBeneficiary(): ?Beneficiary
    {
        return $this->beneficiary;
    }

    public function setBeneficiary(?Beneficiary $beneficiary): static
    {
        $this->beneficiary = $beneficiary;
        return $this;
    }
}
