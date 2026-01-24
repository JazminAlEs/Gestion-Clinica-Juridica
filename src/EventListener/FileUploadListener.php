<?php

namespace App\EventListener;

use App\Entity\File;
use Doctrine\ORM\Event\LifecycleEventArgs;
use Doctrine\ORM\Event\PreUpdateEventArgs;
use Symfony\Component\String\Slugger\SluggerInterface;

class FileUploadListener
{
    private string $uploadsDirectory;
    private SluggerInterface $slugger;

    public function __construct(string $uploadsDirectory, SluggerInterface $slugger)
    {
        $this->uploadsDirectory = $uploadsDirectory;
        $this->slugger = $slugger;
    }

    public function prePersist(LifecycleEventArgs $args): void
    {
        $entity = $args->getEntity();

        if (!$entity instanceof File) {
            return;
        }

        $this->uploadFile($entity);
    }

    public function preUpdate(PreUpdateEventArgs $args): void
    {
        $entity = $args->getEntity();

        if (!$entity instanceof File) {
            return;
        }

        $this->uploadFile($entity);
    }

    private function uploadFile(File $fileEntity): void
    {
        $uploadedFile = $fileEntity->getFile();

        if (!$uploadedFile) {
            return;
        }

        $originalFilename = pathinfo($uploadedFile->getClientOriginalName(), PATHINFO_FILENAME);
        $safeFilename = $this->slugger->slug($originalFilename);
        $newFilename = $safeFilename . '-' . uniqid() . '.' . $uploadedFile->guessExtension();

        $uploadedFile->move($this->uploadsDirectory, $newFilename);

        $fileEntity->setName($newFilename);
        $fileEntity->setOriginalName($uploadedFile->getClientOriginalName());
        $fileEntity->setMimeType($uploadedFile->getMimeType());
        $fileEntity->setSize($uploadedFile->getSize());

        // Limpiamos el archivo temporal
        $fileEntity->setFile(null);
    }
}