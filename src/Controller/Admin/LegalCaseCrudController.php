<?php

namespace App\Controller\Admin;

use App\Entity\LegalCase;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;

class LegalCaseCrudController extends AbstractCrudController
{
    private AdminUrlGenerator $adminUrlGenerator;

    public function __construct(adminUrlGenerator $adminUrlGenerator)
    {
        $this->adminUrlGenerator = $adminUrlGenerator;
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
            ->setDefaultSort(['id' => 'DESC']);
    }

    public function configureActions(Actions $actions): Actions
    {
        return $actions
            ->add(Crud::PAGE_INDEX, Action::DETAIL)
            ->disable(Action::DELETE, Action::BATCH_DELETE);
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
            TextEditorField::new('description')->setLabel('legal_case.description'),

            FormField::addPanel('legal_case.relationships')->setColumns(6),
            AssociationField::new('assignedStudent')->setLabel('legal_case.student')->autocomplete(),
            AssociationField::new('assignedProfessor')->setLabel('legal_case.professor')->autocomplete(),
            AssociationField::new('type')->setLabel('legal_case.type')->setCrudController(CaseTypeCrudController::class)->autocomplete(),
            AssociationField::new('status')->setLabel('legal_case.status')->setCrudController(CaseStatusCrudController::class)->autocomplete(),
            AssociationField::new('organization')->setLabel('legal_case.organization')->autocomplete(),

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

            FormField::addPanel('legal_case.relationships')->setColumns(6),
            AssociationField::new('assignedStudent')->setLabel('legal_case.student')->autocomplete(),
            AssociationField::new('assignedProfessor')->setLabel('legal_case.professor')->autocomplete(),
            AssociationField::new('type')->setLabel('legal_case.type')->setCrudController(CaseTypeCrudController::class)->setTemplatePath('admin/field/case_type_badge.html.twig'),
            AssociationField::new('status')->setLabel('legal_case.status')->setCrudController(CaseStatusCrudController::class)->setTemplatePath('admin/field/case_type_badge.html.twig'),
            AssociationField::new('organization')->setLabel('legal_case.organization')->autocomplete(),

            FormField::addTab('common.registry'),

            FormField::addPanel('common.timestamps')->setColumns(6),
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
}
