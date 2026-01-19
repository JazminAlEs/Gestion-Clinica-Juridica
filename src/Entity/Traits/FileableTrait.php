<?php


namespace App\Entity\Traits;

use App\Entity\File;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

trait FileableTrait
{
    /**
     * @var Collection<int, File>
     */
    #[Assert\Valid]
    #[ORM\ManyToMany(targetEntity: File::class, cascade: ['all'], orphanRemoval: true)]
    protected $files;

    /**
     * @return Collection|File[]
     */
    public function getFiles(): Collection
    {
        return $this->files ?: $this->files = new ArrayCollection();
    }

    public function addFile(File $file): void
    {
        if (!$this->hasFile($file)) {
            $this->getFiles()->add($file);
        }
    }

    public function removeFile(File $file): void
    {
        $this->getFiles()->removeElement($file);
    }

    public function hasFile(File $file): bool
    {
        return $this->getFiles()->contains($file);
    }
}
