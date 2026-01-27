<?php

namespace App\Controller\Admin;

use App\Entity\File;
use App\Entity\LegalCase;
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
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\Field;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\Form\Extension\Core\Type\FileType as SymfonyFileType;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\String\Slugger\SluggerInterface;

class LegalCaseCrudController extends AbstractCrudController
{
    private AdminUrlGenerator $adminUrlGenerator;
    private SluggerInterface $slugger;
    private string $uploadsDirectory;

    public function __construct(adminUrlGenerator $adminUrlGenerator, SluggerInterface $slugger, string $uploadsDirectory)
    {
        $this->adminUrlGenerator = $adminUrlGenerator;
        $this->slugger = $slugger;
        $this->uploadsDirectory = $uploadsDirectory;
    }

    public static function getEntityFqcn(): string
    {
        return LegalCase::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('legal_case.singular')
            ->setEntityLabelInPlural('legal_case.plural')
            ->setDefaultSort(['createdAt' => 'DESC']);
    }

    public function createIndexQueryBuilder(SearchDto $searchDto, EntityDto $entityDto, FieldCollection $fields, FilterCollection $filters): QueryBuilder
    {
        $qb = parent::createIndexQueryBuilder($searchDto, $entityDto, $fields, $filters);
        $user = $this->getUser();

        if (!$user) {
            return $qb->andWhere('1 = 0');
        }

        // Admin->all
        if ($this->isGranted('ROLE_ADMIN')) {
            return $qb;
        }

        // Professor->casos asignado
        if ($this->isGranted('ROLE_PROFESSOR')) {
            $professor = $user->getProfessor();
            if ($professor) {
                return $qb
                    ->andWhere('entity.assignedProfessor = :professor')
                    ->setParameter('professor', $professor);
            }
        }

        // Student->sus casos
        if ($this->isGranted('ROLE_STUDENT')) {
            $student = $user->getStudent();
            if ($student) {
                return $qb
                    ->andWhere('entity.assignedStudent = :student')
                    ->setParameter('student', $student);
            }
        }

        // Beneficiario->sus casos
        if ($this->isGranted('ROLE_BENEFICIARY')) {
            $beneficiary = $user->getBeneficiary();
            if ($beneficiary) {
                return $qb
                    ->andWhere('entity.beneficiary = :beneficiary')
                    ->setParameter('beneficiary', $beneficiary);
            }
        }

        // Organization->sus casos
        if ($this->isGranted('ROLE_ORGANIZATION')) {
            $organization = $user->getOrganization();
            if ($organization) {
                return $qb
                    ->andWhere('entity.organization = :organization')
                    ->setParameter('organization', $organization);
            }
        }

        return $qb->andWhere('1 = 0');
    }

    public function configureActions(Actions $actions): Actions
    {
        // Crear acción personalizada para generar PDF
        $generatePdf = Action::new('generatePdf', 'Generar Informe', 'fa fa-file-pdf')
            ->linkToRoute('admin_legal_case_generate_pdf', function (LegalCase $entity): array {
                return ['id' => $entity->getId()];
            })
            ->addCssClass('btn btn-outline-secondary btn-sm');

        return $actions
            ->add(Crud::PAGE_INDEX, Action::DETAIL)
            ->add(Crud::PAGE_INDEX, $generatePdf)
            ->disable(Action::DELETE, Action::BATCH_DELETE);
    }

    public function configureFilters(Filters $filters): Filters
    {
        return $filters
            ->add('title')
            ->add('assignedStudent')
            ->add('assignedProfessor')
            ->add('beneficiary')
            ->add('type')
            ->add('status')
            ->add('organization')
            ->add('createdAt')
            ->add('updatedAt');
    }

    public function configureIndexFields(): iterable
    {
        return [
            IdField::new('id')->setLabel('ID')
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
            TextField::new('title')->setLabel('legal_case.title'),
            AssociationField::new('assignedStudent')->setLabel('legal_case.assignedStudent'),
            AssociationField::new('assignedProfessor')->setLabel('legal_case.assignedProfessor'),
            AssociationField::new('beneficiary')
                ->setLabel('legal_case.beneficiary'),
            AssociationField::new('type')
                ->setLabel('legal_case.type')
                ->setCrudController(CaseTypeCrudController::class)
                ->setTemplatePath('admin/field/case_type_badge.html.twig'),
            AssociationField::new('status')
                ->setLabel('legal_case.status')
                ->setCrudController(CaseStatusCrudController::class)
                ->setTemplatePath('admin/field/case_status_badge.html.twig'),
        ];
    }

    // NEW
    public function configureNewFields(): iterable
    {
        return [
            FormField::addTab('common.general'),

            FormField::addPanel('common.basic_data')->setColumns(6),
            TextField::new('title')->setLabel('legal_case.title'),
            TextareaField::new('description')
                ->setLabel('legal_case.description')
                ->setFormTypeOption('attr', ['rows' => 8]),

            FormField::addTab('legal_case.relationships'),
            FormField::addPanel('legal_case.relationships')->setColumns(6),
            AssociationField::new('assignedStudent')->setLabel('legal_case.student')->autocomplete(),
            AssociationField::new('assignedProfessor')->setLabel('legal_case.professor')->autocomplete(),
            AssociationField::new('beneficiary')
                ->setLabel('legal_case.beneficiary')
                ->autocomplete(),
            AssociationField::new('type')->setLabel('legal_case.type')->setCrudController(CaseTypeCrudController::class)->autocomplete(),
            AssociationField::new('status')->setLabel('legal_case.status')->setCrudController(CaseStatusCrudController::class)->autocomplete(),
            AssociationField::new('organization')->setLabel('legal_case.organization')->autocomplete(),

            FormField::addTab('common.files'),
            AssociationField::new('files')
                ->setLabel('legal_case.existing_files')
                ->setTemplatePath('admin/field/files_list.html.twig')
                ->setCustomOption('allowDelete', true),

            Field::new('uploadedFiles', 'file.add')
                ->setFormType(SymfonyFileType::class)
                ->setFormTypeOptions([
                    'mapped' => false,
                    'required' => false,
                    'multiple' => true,
                    'attr' => ['accept' => '.pdf,.png,.jpg,.jpeg,.doc,.docx']
                ])
                ->setHelp('file.select'),

            FormField::addTab('common.registry'),
            FormField::addPanel('common.timestamps')->setColumns(6),
            DateTimeField::new('createdAt')->setLabel('common.created_at')->setDisabled(true),
            DateTimeField::new('updatedAt')->setLabel('common.updated_at')->setDisabled(true),

            FormField::addPanel('common.audit')->setColumns(6),
            TextField::new('createdBy')->setLabel('common.created_by')->setDisabled(true),
            TextField::new('updatedBy')->setLabel('common.updated_by')->setDisabled(true),
        ];
    }

    // EDIT
    public function configureEditFields(): iterable
    {
        return $this->configureNewFields();
    }

    // DETAIL
    public function configureDetailFields(): iterable
    {
        return [
            FormField::addTab('common.general'),

            FormField::addPanel('common.basic_data')->setColumns(6),
            IdField::new('id')->setLabel('common.id'),
            TextField::new('title')->setLabel('legal_case.title'),
            TextEditorField::new('description')
                ->setLabel('legal_case.description')
                ->setTemplatePath('admin/field/plain_text.html.twig'),

            Field::new('aiSuggestion')
                ->setLabel('Análisis IA')
                ->setTemplatePath('admin/field/ai_suggestion_display.html.twig')
                ->hideOnIndex(),

            FormField::addTab('legal_case.relationships'),
            FormField::addPanel('legal_case.relationships')->setColumns(6),
            AssociationField::new('assignedStudent')->setLabel('legal_case.student')->autocomplete(),
            AssociationField::new('assignedProfessor')->setLabel('legal_case.professor')->autocomplete(),
            AssociationField::new('beneficiary')
                ->setLabel('legal_case.beneficiary'),
            AssociationField::new('type')->setLabel('legal_case.type')->setCrudController(CaseTypeCrudController::class)->setTemplatePath('admin/field/case_type_badge.html.twig'),
            AssociationField::new('status')->setLabel('legal_case.status')->setCrudController(CaseStatusCrudController::class)->setTemplatePath('admin/field/case_type_badge.html.twig'),
            AssociationField::new('organization')->setLabel('legal_case.organization')->autocomplete(),

            FormField::addTab('project.files'),
            AssociationField::new('files')
                ->setLabel('project.files')
                ->setTemplatePath('file/files_download_list.html.twig')
                ->setCustomOption('adminUrlGenerator', $this->adminUrlGenerator),

            FormField::addTab('common.registry'),
            DateTimeField::new('createdAt')->setLabel('common.created_at'),
            DateTimeField::new('updatedAt')->setLabel('common.updated_at'),

            FormField::addPanel('common.audit')->setColumns(6),
            TextField::new('createdBy')->setLabel('common.created_by'),
            TextField::new('updatedBy')->setLabel('common.updated_by'),
        ];
    }

    public function configureFields(string $pageName): iterable
    {
        switch ($pageName) {
            case Crud::PAGE_INDEX:
                return $this->configureIndexFields();
            case Crud::PAGE_NEW:
                return $this->configureNewFields();
            case Crud::PAGE_EDIT:
                return $this->configureEditFields();
            case Crud::PAGE_DETAIL:
                return $this->configureDetailFields();
        }

        return [];
    }

    public function persistEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        if (!$entityInstance instanceof LegalCase) {
            parent::persistEntity($entityManager, $entityInstance);
            return;
        }

        $this->handleAISuggestion($entityInstance);

        $this->handleFileUploads($entityInstance);
        parent::persistEntity($entityManager, $entityInstance);
    }

    public function updateEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        if (!$entityInstance instanceof LegalCase) {
            parent::updateEntity($entityManager, $entityInstance);
            return;
        }

        $this->handleAISuggestion($entityInstance);

        $this->handleFileUploads($entityInstance);
        parent::updateEntity($entityManager, $entityInstance);
    }

    private function handleFileUploads(LegalCase $legalCase): void
    {
        $form = $this->getContext()->getRequest()->files->get('LegalCase');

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

            $originalFilename = $uploadedFile->getClientOriginalName();
            $mimeType = $uploadedFile->getMimeType();
            $size = $uploadedFile->getSize();
            $extension = $uploadedFile->guessExtension();

            $safeFilename = $this->slugger->slug(pathinfo($originalFilename, PATHINFO_FILENAME));
            $newFilename = $safeFilename . '-' . uniqid() . '.' . $extension;

            $uploadedFile->move($this->uploadsDirectory, $newFilename);

            $fileEntity = new File();
            $fileEntity->setName($newFilename);
            $fileEntity->setOriginalName($originalFilename);
            $fileEntity->setMimeType($mimeType);
            $fileEntity->setSize($size);

            $legalCase->addFile($fileEntity);
        }
    }

    private function handleAISuggestion(LegalCase $legalCase): void
    {
        $request = $this->getContext()->getRequest();
        $data = $request->request->all('LegalCase');

        if (isset($data['aiSuggestion']) && !empty($data['aiSuggestion'])) {
            $aiSuggestion = json_decode($data['aiSuggestion'], true);
            if ($aiSuggestion) {
                $legalCase->setAiSuggestion($aiSuggestion);
            }
        }
    }
}
