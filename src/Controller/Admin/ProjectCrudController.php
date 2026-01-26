<?php

namespace App\Controller\Admin;

use App\Entity\File;
use App\Entity\Organization;
use App\Entity\Professor;
use App\Entity\Project;
use App\Entity\ProjectType;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\Field;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\Form\Extension\Core\Type\FileType as SymfonyFileType;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\String\Slugger\SluggerInterface;

class ProjectCrudController extends AbstractCrudController
{
    private AdminUrlGenerator $adminUrlGenerator;
    private string $uploadsDirectory;
    private SluggerInterface $slugger;

    public function __construct(
        AdminUrlGenerator $adminUrlGenerator,
        string            $uploadsDirectory,
        SluggerInterface  $slugger
    )
    {
        $this->adminUrlGenerator = $adminUrlGenerator;
        $this->uploadsDirectory = $uploadsDirectory;
        $this->slugger = $slugger;
    }

    public static function getEntityFqcn(): string
    {
        return Project::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setFormOptions(['attr' => ['enctype' => 'multipart/form-data']])
            ->setEntityLabelInSingular('project.singular')
            ->setEntityLabelInPlural('project.plural')
            ->setDefaultSort(['id' => 'DESC']);
    }

    public function configureActions(Actions $actions): Actions
    {
        return $actions
            ->add(Crud::PAGE_INDEX, Action::DETAIL)
            ->disable(Action::DELETE, Action::BATCH_DELETE);
    }

    public function configureFilters(Filters $filters): Filters
    {
        return $filters
            ->add('title')
            ->add('description')
            ->add('startDate')
            ->add('endDate')
            ->add('projectStatus')
            ->add('projectType')
            ->add('students')
            ->add('coordinator')
            ->add('professors')
            ->add('organization')
            ->add('createdAt')
            ->add('updatedAt');
    }

    public function configureIndexFields(): iterable
    {
        return [
            IdField::new('id')
                ->setLabel('ID')
                ->formatValue(function ($value, $entity) {
                    return sprintf(
                        '<a href="%s">%d</a>',
                        $this->adminUrlGenerator
                            ->setAction(Crud::PAGE_DETAIL)
                            ->setEntityId($entity->getId())
                            ->generateUrl(),
                        $value
                    );
                }),

            TextField::new('title')->setLabel('project.title'),

            AssociationField::new('projectType')
                ->setLabel('project.type')
                ->setCrudController(ProjectTypeCrudController::class)
                ->setTemplatePath('admin/field/project_type_badge.html.twig')
                ->setCssClass('text-start'),

            AssociationField::new('projectStatus')
                ->setLabel('project.status')
                ->setCrudController(ProjectStatusCrudController::class)
                ->setTemplatePath('admin/field/project_status_badge.html.twig'),

            DateField::new('startDate')->setLabel('project.start_date'),
            DateField::new('endDate')->setLabel('project.end_date'),
        ];
    }

    public function configureNewFields(): iterable
    {
        return [
            FormField::addTab('common.general'),

            FormField::addPanel('common.basic_data')->setColumns(3),
            TextField::new('title')->setLabel('project.title'),
            TextEditorField::new('description')->setLabel('project.description'),

            FormField::addPanel('project.dates')->setColumns(3),
            DateField::new('startDate')->setLabel('project.start_date'),
            DateField::new('endDate')->setLabel('project.end_date'),

            FormField::addTab('common.relationships'),
            FormField::addPanel('common.relationships')->setColumns(6),
            AssociationField::new('projectStatus')
                ->setLabel('project.status')
                ->setCrudController(ProjectStatusCrudController::class)
                ->autocomplete(),

            AssociationField::new('projectType')
                ->setLabel('project.type')
                ->setCrudController(ProjectTypeCrudController::class)
                ->autocomplete(),

            AssociationField::new('coordinator')
                ->setLabel('project.coordinator')
                ->autocomplete(),

            AssociationField::new('students')
                ->setLabel('project.students')
                ->autocomplete(),

            AssociationField::new('professors')
                ->setLabel('project.professors')
                ->autocomplete(),

            AssociationField::new('organization')
                ->setLabel('project.organization')
                ->autocomplete(),

            FormField::addTab('common.registry'),

            FormField::addPanel('common.timestamps')->setColumns(6),
            DateField::new('createdAt')->setLabel('common.created_at')->setDisabled(true),
            DateField::new('updatedAt')->setLabel('common.updated_at')->setDisabled(true),

            FormField::addPanel('common.audit')->setColumns(6),
            TextField::new('createdBy')->setLabel('common.created_by')->setDisabled(true),
            TextField::new('updatedBy')->setLabel('common.updated_by')->setDisabled(true),

            FormField::addTab('common.files'),
            FormField::addPanel('common.files')->setColumns(12),
//            Field::new('uploadedFiles', 'project.files')
//                ->setFormType(SymfonyFileType::class)
//                ->setFormTypeOptions([
//                    'mapped' => false,
//                    'required' => false,
//                    'multiple' => true,
//                    'attr' => [
//                        'accept' => '.pdf,.png,.jpg,.jpeg,.doc,.docx'
//                    ],
//                ])
//                ->setHelp('file.select_files'),
            //Archivos Existentes
            AssociationField::new('files')
                ->setLabel('project.existing_files')
                ->setTemplatePath('admin/field/files_list.html.twig')
                ->setCustomOption('allowDelete', true),

            // Subir nuevos archivos
            Field::new('uploadedFiles', 'file.add')
                ->setFormType(SymfonyFileType::class)
                ->setFormTypeOptions([
                    'mapped' => false,
                    'required' => false,
                    'multiple' => true,
                    'attr' => ['accept' => '.pdf,.png,.jpg,.jpeg,.doc,.docx']
                ])
                ->setHelp('file.select')
        ];
    }

    public function configureEditFields(): iterable
    {
        return $this->configureNewFields();
    }

    public function configureDetailFields(): iterable
    {
        return [
            FormField::addTab('common.general'),

            FormField::addPanel('common.basic_data')->setColumns(6),
            IdField::new('id')->setLabel('common.id'),
            TextField::new('title')->setLabel('project.title'),
            TextEditorField::new('description')
                ->setLabel('project.description')
                ->setTemplatePath('admin/field/plain_text.html.twig'),

            FormField::addPanel('project.dates')->setColumns(6),
            DateField::new('startDate')->setLabel('project.start_date'),
            DateField::new('endDate')->setLabel('project.end_date'),

            FormField::addPanel('project.relationships')->setColumns(6),
            AssociationField::new('projectStatus')
                ->setLabel('project.status')
                ->setCrudController(ProjectStatusCrudController::class)
                ->setTemplatePath('admin/field/case_type_badge.html.twig'),

            AssociationField::new('projectType')
                ->setLabel('project.type')
                ->setTemplatePath('admin/field/collection_link_list.html.twig')
                ->setCustomOption('targetCrud', ProjectType::class)
                ->setCustomOption('adminUrlGenerator', $this->adminUrlGenerator),

            AssociationField::new('students')
                ->setLabel('project.students')
                ->setTemplatePath('admin/field/collection_link_list.html.twig')
                ->setCustomOption('targetCrud', StudentCrudController::class)
                ->setCustomOption('adminUrlGenerator', $this->adminUrlGenerator),

            AssociationField::new('professors')
                ->setLabel('project.professors')
                ->setTemplatePath('admin/field/collection_link_list.html.twig')
                ->setCustomOption('targetCrud', Professor::class)
                ->setCustomOption('adminUrlGenerator', $this->adminUrlGenerator),

            AssociationField::new('organization')
                ->setLabel('project.organization')
                ->setTemplatePath('admin/field/collection_link_list.html.twig')
                ->setCustomOption('targetCrud', Organization::class)
                ->setCustomOption('adminUrlGenerator', $this->adminUrlGenerator),

            FormField::addTab('common.registry'),

            FormField::addPanel('common.timestamps')->setColumns(6),
            DateField::new('createdAt')->setLabel('common.created_at'),
            DateField::new('updatedAt')->setLabel('common.updated_at'),

            FormField::addPanel('common.audit')->setColumns(6),
            TextField::new('createdBy')->setLabel('common.created_by'),
            TextField::new('updatedBy')->setLabel('common.updated_by'),

            FormField::addTab('project.files'),
            AssociationField::new('files')
                ->setLabel('project.files')
                ->setTemplatePath('file/files_download_list.html.twig')
                ->setCustomOption('adminUrlGenerator', $this->adminUrlGenerator),
        ];
    }

    public function configureFields(string $pageName): iterable
    {
        return match ($pageName) {
            Crud::PAGE_INDEX => $this->configureIndexFields(),
            Crud::PAGE_NEW => $this->configureNewFields(),
            Crud::PAGE_EDIT => $this->configureEditFields(),
            Crud::PAGE_DETAIL => $this->configureDetailFields(),
            default => [],
        };
    }

    public function persistEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        if (!$entityInstance instanceof Project) {
            parent::persistEntity($entityManager, $entityInstance);
            return;
        }

        $this->handleFileUploads($entityInstance);
        parent::persistEntity($entityManager, $entityInstance);
    }

    public function updateEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        if (!$entityInstance instanceof Project) {
            parent::updateEntity($entityManager, $entityInstance);
            return;
        }

        $this->handleFileUploads($entityInstance);
        parent::updateEntity($entityManager, $entityInstance);
    }

    private function handleFileUploads(Project $project): void
    {
        $form = $this->getContext()->getRequest()->files->get('Project');

        if (!isset($form['uploadedFiles'])) {
            return;
        }

        $uploadedFiles = $form['uploadedFiles'];

        if (!is_array($uploadedFiles)) {
            $uploadedFiles = [$uploadedFiles];
        }

        foreach ($uploadedFiles as $uploadedFile) {
            if (!$uploadedFile instanceof UploadedFile) {
                continue;
            }

            // IMPORTANTE: Obtener toda la información ANTES de mover el archivo
            $originalFilename = $uploadedFile->getClientOriginalName();
            $mimeType = $uploadedFile->getMimeType(); // Obtener ANTES de mover
            $size = $uploadedFile->getSize(); // Obtener ANTES de mover
            $extension = $uploadedFile->guessExtension();

            // Generar nombre único
            $safeFilename = $this->slugger->slug(pathinfo($originalFilename, PATHINFO_FILENAME));
            $newFilename = $safeFilename . '-' . uniqid() . '.' . $extension;

            // Mover archivo a su destino final
            $uploadedFile->move($this->uploadsDirectory, $newFilename);

            // Crear y configurar la entidad File con la información guardada
            $fileEntity = new File();
            $fileEntity->setName($newFilename);
            $fileEntity->setOriginalName($originalFilename);
            $fileEntity->setMimeType($mimeType);
            $fileEntity->setSize($size);

            // Asociar al proyecto
            $project->addFile($fileEntity);
        }
    }
}
