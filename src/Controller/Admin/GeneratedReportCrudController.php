<?php

namespace App\Controller\Admin;

use App\Entity\GeneratedReport;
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
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;

class GeneratedReportCrudController extends AbstractCrudController
{
    private AdminUrlGenerator $adminUrlGenerator;

    public function __construct(AdminUrlGenerator $adminUrlGenerator)
    {
        $this->adminUrlGenerator = $adminUrlGenerator;
    }

    public static function getEntityFqcn(): string
    {
        return GeneratedReport::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('report.singular')
            ->setEntityLabelInPlural('report.plural')
            ->setDefaultSort(['createdAt' => 'DESC'])
            ->setSearchFields(['title', 'filename', 'createdBy']);
    }

    public function createIndexQueryBuilder(SearchDto $searchDto, EntityDto $entityDto, FieldCollection $fields, FilterCollection $filters): QueryBuilder
    {
        $qb = parent::createIndexQueryBuilder($searchDto, $entityDto, $fields, $filters);
        $user = $this->getUser();

        if (!$user) {
            return $qb->andWhere('1 = 0');
        }

        // Admin puede ver todos
        if ($this->isGranted('ROLE_ADMIN')) {
            return $qb;
        }

        // Profesores ven informes de sus casos
        if ($this->isGranted('ROLE_PROFESSOR')) {
            $professor = $user->getProfessor();
            if ($professor) {
                return $qb
                    ->leftJoin('entity.legalCase', 'lc')
                    ->andWhere('lc.assignedProfessor = :professor OR entity.createdBy = :username')
                    ->setParameter('professor', $professor)
                    ->setParameter('username', $user->getUserIdentifier());
            }
        }

        // Estudiantes ven informes de sus casos
        if ($this->isGranted('ROLE_STUDENT')) {
            $student = $user->getStudent();
            if ($student) {
                return $qb
                    ->leftJoin('entity.legalCase', 'lc')
                    ->andWhere('lc.assignedStudent = :student OR entity.createdBy = :username')
                    ->setParameter('student', $student)
                    ->setParameter('username', $user->getUserIdentifier());
            }
        }

        return $qb->andWhere('1 = 0');
    }

    public function configureActions(Actions $actions): Actions
    {
        // Acción personalizada para descargar el PDF
        $downloadPdf = Action::new('downloadPdf', 'report.download', 'fa fa-download')
            ->linkToRoute('admin_report_download', function (GeneratedReport $entity): array {
                return ['id' => $entity->getId()];
            })
            ->addCssClass('btn btn-outline-primary btn-sm');

        return $actions
            ->add(Crud::PAGE_INDEX, Action::DETAIL)
            ->add(Crud::PAGE_INDEX, $downloadPdf)
            ->add(Crud::PAGE_DETAIL, $downloadPdf)
            ->disable(Action::NEW, Action::EDIT, Action::DELETE);
    }

    public function configureFilters(Filters $filters): Filters
    {
        return $filters
            ->add('title')
            ->add('reportType')
            ->add('legalCase')
            ->add('createdBy')
            ->add('createdAt');
    }

    public function configureFields(string $pageName): iterable
    {
        $fields = [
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
            TextField::new('title')->setLabel('report.title'),
            TextField::new('reportType')->setLabel('report.type'),
            AssociationField::new('legalCase')
                ->setLabel('report.legal_case')
                ->autocomplete(),
            TextField::new('createdBy')->setLabel('report.generated_by'),
            DateTimeField::new('createdAt')->setLabel('report.created_at'),
        ];

        if ($pageName === Crud::PAGE_DETAIL) {
            $fields[] = TextField::new('filename')->setLabel('report.filename');
            $fields[] = IntegerField::new('fileSize')
                ->setLabel('report.file_size')
                ->formatValue(function ($value) {
                    return $this->formatBytes($value);
                });
            $fields[] = TextareaField::new('notes')->setLabel('report.notes');
        }

        return $fields;
    }

    private function formatBytes(?int $bytes): string
    {
        if ($bytes === null) {
            return 'N/A';
        }

        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        }

        return $bytes . ' bytes';
    }
}