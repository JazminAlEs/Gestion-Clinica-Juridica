<?php

namespace App\Controller\Admin;

use App\Entity\Student;
use Doctrine\ORM\QueryBuilder;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;

class StudentCrudController extends AbstractCrudController
{
    private AdminUrlGenerator $adminUrlGenerator;

    public function __construct(AdminUrlGenerator $adminUrlGenerator)
    {
        $this->adminUrlGenerator = $adminUrlGenerator;
    }

    public static function getEntityFqcn(): string
    {
        return Student::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('student.singular')
            ->setEntityLabelInPlural('student.plural')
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
            ->add('firstName')
            ->add('lastName')
            ->add('degree')
            ->add('user')
            ->add('tutor')
            ->add('internshipStart')
            ->add('internshipEnd')
            ->add('active')
            ->add('createdAt')
            ->add('updatedAt');
    }

    public function configureIndexFields(): iterable
    {
        return [
            IdField::new('id')->setLabel('common.id')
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
            TextField::new('firstName')->setLabel('student.first_name'),
            TextField::new('lastName')->setLabel('student.last_name'),
            TextField::new('degree')->setLabel('student.degree'),
            TextField::new('phone')->setLabel('student.phone'),
            TextField::new('contactEmail')->setLabel('student.contact_email'),
            BooleanField::new('active')->setLabel('common.active'),
        ];
    }

    public function configureNewFields(): iterable
    {
        return [
            FormField::addTab('common.general'),

            FormField::addPanel('common.basic_data')->setColumns(6),
            TextField::new('firstName')->setLabel('student.first_name'),
            TextField::new('lastName')->setLabel('student.last_name'),
            TextField::new('degree')->setLabel('student.degree'),
            AssociationField::new('user')->setLabel('student.user')->autocomplete(),
            AssociationField::new('tutor')
                ->setLabel('student.tutor')
                ->autocomplete()
                ->setQueryBuilder(function (QueryBuilder $qb) {
                    return $qb
                        ->leftJoin('entity.user', 'u')
                        ->andWhere('u.roles LIKE :role')
                        ->setParameter('role', '%ROLE_PROFESSOR%')
                        ->orderBy('entity.firstName', 'ASC');
                }),
            DateField::new('internshipStart')->setLabel('student.internship_start'),
            DateField::new('internshipEnd')->setLabel('student.internship_end'),
            BooleanField::new('active')->setLabel('common.active'),

            FormField::addTab('student.contact')->setColumns(6),
            TextField::new('phone')->setLabel('student.phone'),
            TextField::new('contactEmail')->setLabel('student.contact_email'),

            FormField::addTab('common.notes'),
            FormField::addPanel('student.notes')->setColumns(6),
            TextEditorField::new('notes')->setLabel('common.notes'),

            FormField::addTab('common.registry'),
            FormField::addPanel('common.timestamps')->setColumns(6),
            DateTimeField::new('createdAt')->setLabel('common.created_at')->setDisabled(true),
            DateTimeField::new('updatedAt')->setLabel('common.updated_at')->setDisabled(true),

            FormField::addPanel('common.audit')->setColumns(6),
            TextField::new('createdBy')->setLabel('common.created_by')->setDisabled(true),
            TextField::new('updatedBy')->setLabel('common.updated_by')->setDisabled(true),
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
            TextField::new('firstName')->setLabel('student.first_name'),
            TextField::new('lastName')->setLabel('student.last_name'),
            TextField::new('degree')->setLabel('student.degree'),
            AssociationField::new('user')->setLabel('student.user'),
            AssociationField::new('tutor')->setLabel('student.tutor'),
            DateField::new('internshipStart')->setLabel('student.internship_start'),
            DateField::new('internshipEnd')->setLabel('student.internship_end'),
            BooleanField::new('active')->setLabel('common.active'),

            FormField::addTab('student.contact')->setColumns(6),
            TextField::new('phone')->setLabel('student.phone'),
            TextField::new('contactEmail')->setLabel('student.contact_email'),

            FormField::addTab('common.notes'),
            FormField::addPanel('student.notes')->setColumns(6),
            TextEditorField::new('notes')->setLabel('common.notes')->setDisabled(true),

            FormField::addTab('common.registry'),
            FormField::addPanel('common.timestamps')->setColumns(6),
            DateTimeField::new('createdAt')->setLabel('common.created_at')->setDisabled(true),
            DateTimeField::new('updatedAt')->setLabel('common.updated_at')->setDisabled(true),

            FormField::addPanel('common.audit')->setColumns(6),
            TextField::new('createdBy')->setLabel('common.created_by')->setDisabled(true),
            TextField::new('updatedBy')->setLabel('common.updated_by')->setDisabled(true),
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
}
