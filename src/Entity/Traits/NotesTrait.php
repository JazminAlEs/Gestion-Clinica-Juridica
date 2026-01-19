<?php

namespace App\Entity\Traits;

use Doctrine\ORM\Mapping as ORM;

trait NotesTrait
{
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $notes = null;

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    public function setNotes(?string $notes): static
    {
        $this->notes = $notes;
        return $this;
    }
}
