<?php

namespace App\Entity;

use App\Entity\Traits\ActivableTrait;
use App\Entity\Traits\ContactableTrait;
use App\Entity\Traits\FileableTrait;
use App\Entity\Traits\NameableTrait;
use App\Entity\Traits\NotesTrait;
use App\Entity\Traits\TimestampableTrait;
use App\Repository\BeneficiaryRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: BeneficiaryRepository::class)]
#[ORM\HasLifecycleCallbacks]
#[UniqueEntity(
    fields: ['user'],
    message: 'beneficiary.unique_user'
)]
class Beneficiary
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

    #[ORM\OneToOne(inversedBy: 'beneficiary', cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinColumn(nullable: false, onDelete: "CASCADE")]
    private ?User $user = null;

    #[ORM\ManyToOne(targetEntity: Organization::class)]
    private ?Organization $organization = null;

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

    public function getOrganization(): ?Organization
    {
        return $this->organization;
    }

    public function setOrganization(?Organization $organization): static
    {
        $this->organization = $organization;

        return $this;
    }

    public function getFullName(): string
    {
        $first = $this->firstName ?? '';
        $last = $this->lastName ?? '';
        $fullName = trim("$first $last");
        return $fullName !== '' ? $fullName : 'Beneficiario';
    }

    public function __toString(): string
    {
        return $this->getFullName();
    }
}
