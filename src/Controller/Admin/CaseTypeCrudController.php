<?php

namespace App\Controller\Admin;

use App\Entity\CaseType;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;

class CaseTypeCrudController extends AbstractCrudController
{
    private AdminUrlGenerator $adminUrlGenerator;

    public function __construct(AdminUrlGenerator $adminUrlGenerator)
    {
        $this->adminUrlGenerator = $adminUrlGenerator;
    }

    public static function getEntityFqcn(): string
    {
        return CaseType::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('case_type.singular')
            ->setEntityLabelInPlural('case_type.plural')
            ->setDefaultSort(['id' => 'DESC']);
    }

    public function configureActions(Actions $actions): Actions
    {
        return $actions
            ->add(Crud::PAGE_INDEX, Action::DETAIL)
            ->disable(Action::BATCH_DELETE, Action::DELETE);
    }

    public function configureFields(string $pageName): iterable
    {
        // INDEX
        if ($pageName === Crud::PAGE_INDEX) {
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
                TextField::new('name')->setLabel('case_type.name'),
                TextField::new('slug')->setLabel('case_type.slug'),
                BooleanField::new('active')->setLabel('common.active'),
            ];
        }

        // NEW
        if ($pageName === Crud::PAGE_NEW) {
            return [
                FormField::addTab('common.general'),

                FormField::addPanel('common.basic_data')->setColumns(6),
                TextField::new('name')->setLabel('case_type.name'),
                TextField::new('slug')->setLabel('case_type.slug'),
                TextEditorField::new('description')->setLabel('case_type.description'),

                FormField::addPanel('common.state')->setColumns(6),
                BooleanField::new('active')->setLabel('common.active'),
            ];
        }

        // EDIT
        if ($pageName === Crud::PAGE_EDIT) {
            return [
                FormField::addTab('common.general'),

                FormField::addPanel('common.basic_data')->setColumns(6),
                IdField::new('id')->setLabel('common.id')->setDisabled(true),
                TextField::new('name')->setLabel('case_type.name'),
                TextField::new('slug')
                    ->setLabel('case_type.slug')
                    ->setDisabled(true),
                TextEditorField::new('description')->setLabel('case_type.description'),

                FormField::addPanel('common.state')->setColumns(6),
                BooleanField::new('active')->setLabel('common.active'),
            ];
        }

        // DETAIL
        if ($pageName === Crud::PAGE_DETAIL) {
            return [
                FormField::addTab('common.general'),

                FormField::addPanel('common.basic_data')->setColumns(6),
                IdField::new('id')->setLabel('common.id'),
                TextField::new('name')->setLabel('case_type.name'),
                TextField::new('slug')->setLabel('case_type.slug'),

                TextEditorField::new('description')
                    ->setLabel('case_type.description')
                    ->setTemplatePath('admin/field/plain_text.html.twig'),

                FormField::addPanel('common.state')->setColumns(6),
                BooleanField::new('active')->setLabel('common.active')
                    ->renderAsSwitch(false)
                    ->setTemplatePath('admin/field/boolean_switch.html.twig'),
            ];
        }

        return [];
    }
}
