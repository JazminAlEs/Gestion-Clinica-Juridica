<?php

namespace App\Controller\Admin;

use App\Entity\File;
use App\Entity\Organization;
use App\Entity\Professor;
use App\Entity\Project;
use App\Entity\ProjectType;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\QueryBuilder;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FieldCollection;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FilterCollection;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Dto\EntityDto;
use EasyCorp\Bundle\EasyAdminBundle\Dto\SearchDto;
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
        $title = 'project.plural';

        if ($this->isGranted('ROLE_STUDENT')) {
            $request = $this->getContext()?->getRequest();
            if ($request) {
                $filterType = $request->query->get('filter');

                if ($filterType === 'coordinator') {
                    $title = 'Proyectos que coordino';
                } elseif ($filterType === 'participant') {
                    $title = 'Proyectos donde participo';
                }
            }
        }

        return $crud
            ->setFormOptions(['attr' => ['enctype' => 'multipart/form-data']])
            ->setEntityLabelInSingular('project.singular')
            ->setEntityLabelInPlural($title)
            ->setDefaultSort(['id' => 'DESC']);
    }


    public function createIndexQueryBuilder(SearchDto $searchDto, EntityDto $entityDto, FieldCollection $fields, FilterCollection $filters): QueryBuilder
    {
        $qb = parent::createIndexQueryBuilder($searchDto, $entityDto, $fields, $filters);
        $user = $this->getUser();

        if (!$user) {
            return $qb->andWhere('1 = 0');
        }

        // Admin - ve todo
        if ($this->isGranted('ROLE_ADMIN')) {
            return $qb;
        }

        // Professor - ve proyectos donde está asignado
        if ($this->isGranted('ROLE_PROFESSOR')) {
            $professor = $user->getProfessor();
            if ($professor) {
                return $qb
                    ->leftJoin('entity.professors', 'p')
                    ->andWhere('p = :professor')
                    ->setParameter('professor', $professor);
            }
        }

        // Student - filtros según el parámetro
        if ($this->isGranted('ROLE_STUDENT')) {
            $student = $user->getStudent();
            if ($student) {
                $request = $this->getContext()->getRequest();
                $filterType = $request->query->get('filter');

                if ($filterType === 'coordinator') {
                    // Solo proyectos que coordina
                    return $qb
                        ->andWhere('entity.coordinator = :student')
                        ->setParameter('student', $student);
                } elseif ($filterType === 'participant') {
                    // Solo proyectos donde participa (pero NO coordina)
                    return $qb
                        ->leftJoin('entity.students', 's')
                        ->andWhere('s = :student AND (entity.coordinator IS NULL OR entity.coordinator != :student)')
                        ->setParameter('student', $student);
                } else {
                    // Por defecto (si accede directamente sin filtro), todos sus proyectos
                    return $qb
                        ->leftJoin('entity.students', 's')
                        ->andWhere('s = :student OR entity.coordinator = :student')
                        ->setParameter('student', $student);
                }
            }
        }

        // Organization - ve solo sus proyectos
        if ($this->isGranted('ROLE_ORGANIZATION')) {
            $organization = $user->getOrganization();
            if ($organization) {
                return $qb
                    ->leftJoin('entity.organization', 'o')
                    ->andWhere('o = :organization')
                    ->setParameter('organization', $organization);
            }
        }

        return $qb->andWhere('1 = 0');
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
