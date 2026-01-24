<?php

namespace App\Controller;

use App\Entity\File;
use App\Form\Type\FileType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\String\Slugger\SluggerInterface;

class FileController extends AbstractController
{
    #[Route('/file/new', name: 'file_new')]
    public function new(Request $request, SluggerInterface $slugger, EntityManagerInterface $em): Response
    {
        $fileEntity = new File();
        $form = $this->createForm(FileType::class, $fileEntity);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $uploadedFile = $form->get('file')->getData();

            $originalFilename = pathinfo($uploadedFile->getClientOriginalName(), PATHINFO_FILENAME);
            $safeFilename = $slugger->slug($originalFilename);
            $newFilename = $safeFilename . '-' . uniqid() . '.' . $uploadedFile->guessExtension();

            $uploadedFile->move(
                $this->getParameter('uploads_directory'),
                $newFilename
            );

            $fileEntity->setName($newFilename);
            $fileEntity->setOriginalName($uploadedFile->getClientOriginalName());
            $fileEntity->setMimeType($uploadedFile->getMimeType());
            $fileEntity->setSize($uploadedFile->getSize());

            $em->persist($fileEntity);
            $em->flush();

            $this->addFlash('success', 'Archivo subido correctamente');
            return $this->redirectToRoute('file_new');
        }

        return $this->render('file/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}