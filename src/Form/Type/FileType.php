<?php

namespace App\Form\Type;

use App\Entity\File;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType as SymfonyFileType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class FileType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('file', SymfonyFileType::class, [
            'label' => 'Seleccionar archivo',
            'mapped' => false,
            'required' => false,
            'attr' => [
                'accept' => '.pdf,.png,.jpg,.jpeg,.doc,.docx'
            ],
            'constraints' => [
                new Assert\File([
                    'maxSize' => '10M',
                    'mimeTypes' => [
                        'image/png',
                        'image/jpeg',
                        'application/pdf',
                        'application/msword',
                        'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
                    ],
                    'mimeTypesMessage' => 'Solo se permiten archivos PDF, PNG, JPG o DOC',
                ])
            ],
        ]);

        // pprocesar el archivo subido
        $builder->addEventListener(FormEvents::SUBMIT, function (FormEvent $event) {
            $fileEntity = $event->getData();
            $form = $event->getForm();

            if ($form->has('file')) {
                $uploadedFile = $form->get('file')->getData();

                if ($uploadedFile) {
                    $fileEntity->setFile($uploadedFile);
                }
            }
        });
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => File::class,
        ]);
    }
}