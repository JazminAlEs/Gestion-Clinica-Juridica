<?php

namespace App\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class ProjectFilesType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('files', FileType::class, [
            'label' => 'Seleccionar archivos',
            'mapped' => false,
            'required' => false,
            'multiple' => true,
            'attr' => [
                'accept' => '.pdf,.png,.jpg,.jpeg,.doc,.docx',
            ],
            'constraints' => [
                new Assert\All([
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
                ])
            ],
            'help' => 'Puedes seleccionar múltiples archivos (máx. 10MB cada uno)'
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => null,
        ]);
    }
}
